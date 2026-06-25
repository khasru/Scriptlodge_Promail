<?php
/**
 * Copyright © Scriptlodge. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace Scriptlodge\Promail\Model;

use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\Data\Collection\AbstractDb;
use Magento\Framework\Escaper;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Framework\Model\AbstractModel;
use Magento\Framework\Model\Context;
use Magento\Framework\Model\ResourceModel\AbstractResource;
use Magento\Framework\Registry;
use Magento\Framework\Stdlib\DateTime\DateTime;
use Magento\Framework\Translate\Inline\StateInterface;
use Magento\Sales\Api\Data\OrderAddressInterface;
use Magento\Sales\Api\Data\OrderInterface;
use Magento\Sales\Api\OrderRepositoryInterface;
use Magento\Sales\Model\Order;
use Magento\Sales\Model\Order\Address\Renderer;
use Magento\Store\Model\ScopeInterface;
use Psr\Log\LoggerInterface;
use Scriptlodge\Promail\Api\Data\PromailTrackingInterface;
use Scriptlodge\Promail\Api\PromailTrackingRepositoryInterface;
use Scriptlodge\Promail\Helper\Data as PromailHelper;

/**
 * Syncs Magento orders to Promail and manages tracking notifications.
 *
 * @codeCoverageIgnore
 */
class ProcessOrder extends AbstractModel
{
    protected const ORDER_URL = 'https://www.deal1.ch/PromailRESTorderV1.php';
    protected const STATUS_URL = 'https://www.deal1.ch/PromailRESTstatusV1.php';
    protected const TRACKING_URL = 'https://www.deal1.ch/PromailRESTstatusV2.php';
    protected const ORDER_LOOKBACK_DAYS = 7;
    protected const PAGE_SIZE = 900;

    /**
     * @var string[]
     */
    protected const EXCLUDED_ORDER_STATES = ['canceled', 'closed'];

    /**
     * @var OrderRepositoryInterface
     */
    protected $_orderRepository;

    /**
     * @var PromailTrackingRepositoryInterface
     */
    protected $_promailTrackingRepository;

    /**
     * @var PromailTrackingInterface
     */
    protected $_promailTrackingInterface;

    /**
     * @var TransportBuilder
     */
    protected $_transportBuilder;

    /**
     * @var StateInterface
     */
    protected $_inlineTranslation;

    /**
     * @var Escaper
     */
    protected $_escaper;

    /**
     * @var PromailTrackingFactory
     */
    protected $_promailTrackingFactory;

    /**
     * @var SearchCriteriaBuilder
     */
    protected $_searchCriteriaBuilder;

    /**
     * @var PromailHelper
     */
    protected $_helper;

    /**
     * @var LoggerInterface
     */
    protected $_logger;

    /**
     * @var Renderer
     */
    protected $_addressRenderer;

    /**
     * @var DateTime
     */
    protected $_dateTime;

    /**
     * @param Context                            $context
     * @param Registry                           $registry
     * @param OrderRepositoryInterface           $orderRepository
     * @param PromailTrackingRepositoryInterface $promailTrackingRepository
     * @param PromailTrackingInterface           $promailTrackingInterface
     * @param TransportBuilder                   $transportBuilder
     * @param StateInterface                     $inlineTranslation
     * @param Escaper                            $escaper
     * @param PromailTrackingFactory             $promailTrackingFactory
     * @param SearchCriteriaBuilder              $searchCriteriaBuilder
     * @param PromailHelper                      $helper
     * @param LoggerInterface                    $logger
     * @param Renderer                           $addressRenderer
     * @param DateTime                           $dateTime
     * @param AbstractResource|null              $resource
     * @param AbstractDb|null                    $resourceCollection
     * @param array                              $data
     */
    public function __construct(
        Context $context,
        Registry $registry,
        OrderRepositoryInterface $orderRepository,
        PromailTrackingRepositoryInterface $promailTrackingRepository,
        PromailTrackingInterface $promailTrackingInterface,
        TransportBuilder $transportBuilder,
        StateInterface $inlineTranslation,
        Escaper $escaper,
        PromailTrackingFactory $promailTrackingFactory,
        SearchCriteriaBuilder $searchCriteriaBuilder,
        PromailHelper $helper,
        LoggerInterface $logger,
        Renderer $addressRenderer,
        DateTime $dateTime,
        ?AbstractResource $resource = null,
        ?AbstractDb $resourceCollection = null,
        array $data = []
    ) {
        parent::__construct($context, $registry, $resource, $resourceCollection, $data);
        $this->_orderRepository = $orderRepository;
        $this->_promailTrackingRepository = $promailTrackingRepository;
        $this->_promailTrackingInterface = $promailTrackingInterface;
        $this->_transportBuilder = $transportBuilder;
        $this->_inlineTranslation = $inlineTranslation;
        $this->_escaper = $escaper;
        $this->_promailTrackingFactory = $promailTrackingFactory;
        $this->_searchCriteriaBuilder = $searchCriteriaBuilder;
        $this->_helper = $helper;
        $this->_logger = $logger;
        $this->_addressRenderer = $addressRenderer;
        $this->_dateTime = $dateTime;
    }

    /**
     * Submit orders to Promail.
     *
     * @param int|string|null $orderId
     * @return bool
     */
    public function sendOrderToPromail($orderId = null): bool
    {
        if (!$this->_helper->isEnabled()) {
            return true;
        }

        $apiConfig = $this->_helper->getConfiguration();
        $apiConfig['api_name'] = 'order';
        $orders = [];

        if ($orderId) {
            $order = $this->_orderRepository->get((int)$orderId);
            $orderArray = $this->makeOrderData($order);
            if ($orderArray !== null) {
                $orders[] = $orderArray;
            }
        } else {
            $from = $this->_dateTime->gmtDate(
                'Y-m-d H:i:s',
                '-' . self::ORDER_LOOKBACK_DAYS . ' days'
            );
            $this->_searchCriteriaBuilder->addFilter('status', self::EXCLUDED_ORDER_STATES, 'nin');
            $this->_searchCriteriaBuilder->addFilter('created_at', $from, 'gt');

            $storeIds = $this->_helper->getCronStoreIds();
            if ($storeIds !== []) {
                $this->_searchCriteriaBuilder->addFilter('store_id', $storeIds, 'in');
            }

            $this->_searchCriteriaBuilder->setPageSize(self::PAGE_SIZE)->setCurrentPage(1);
            $searchCriteria = $this->_searchCriteriaBuilder->create();

            foreach ($this->_orderRepository->getList($searchCriteria)->getItems() as $order) {
                $orderArray = $this->makeOrderData($order);
                if ($orderArray !== null) {
                    $orders[] = $orderArray;
                }
            }
        }

        if ($orders === []) {
            return true;
        }

        $orderRequestData = [
            'partner' => array_merge($apiConfig, ['orders' => $orders]),
        ];

        $response = $this->_helper->sendCurlRequest(
            self::ORDER_URL,
            (string)json_encode($orderRequestData),
            'POST'
        );

        if ($response !== false) {
            $this->saveRequest($orders);
        }

        return true;
    }

    /**
     * Build Promail order payload from a Magento order.
     *
     * @param OrderInterface $order
     * @return array<string, mixed>|null
     */
    protected function makeOrderData(OrderInterface $order): ?array
    {
        if (!$this->isOrderEligibleForPromail($order)) {
            return null;
        }

        $shippingAddress = $order->getShippingAddress();
        if ($shippingAddress === null) {
            return null;
        }

        return $this->buildOrderRequestData($order, $shippingAddress);
    }

    /**
     * Whether an order should be submitted to Promail.
     *
     * @param OrderInterface $order
     */
    protected function isOrderEligibleForPromail(OrderInterface $order): bool
    {
        if (!$this->_helper->isStoreAllowed((int)$order->getStoreId())) {
            return false;
        }

        if ($order instanceof Order && !$order->hasShipments()) {
            return false;
        }

        if (in_array((string)$order->getState(), self::EXCLUDED_ORDER_STATES, true)) {
            return false;
        }

        return !$this->hasExistingTrackingRecord((string)$order->getIncrementId());
    }

    /**
     * Whether a Promail tracking record already exists for the order.
     *
     * @param string $orderIncrementedId
     */
    protected function hasExistingTrackingRecord(string $orderIncrementedId): bool
    {
        try {
            $tracking = $this->_promailTrackingRepository->getByOrderId($orderIncrementedId);

            return !empty($tracking->getItems());
        } catch (NoSuchEntityException $e) {
            return true;
        }
    }

    /**
     * Build the Promail order request array.
     *
     * @param OrderInterface           $order
     * @param OrderAddressInterface    $shippingAddress
     * @return array
     */
    protected function buildOrderRequestData(
        OrderInterface $order,
        OrderAddressInterface $shippingAddress
    ): array {
        $payment = $order->getPayment();
        $paymentMethod = $payment ? $payment->getMethodInstance()->getTitle() : '';
        $streets = $shippingAddress->getStreet();
        $street = is_array($streets) ? implode(' ', $streets) : (string)$streets;

        $requestData = [
            'lieferschein_nr' => $order->getIncrementId(),
            'rechnungs_nr' => '',
            'emp_firma' => $shippingAddress->getCompany(),
            'emp_name' => $shippingAddress->getName(),
            'emp_strasse' => $street,
            'emp_hausnr' => '',
            'emp_plz' => $shippingAddress->getPostcode(),
            'emp_ort' => htmlentities((string)$shippingAddress->getCity(), ENT_COMPAT),
            'emp_land' => $shippingAddress->getCountryId(),
            'emp_email' => $shippingAddress->getEmail(),
            'emp_tel' => $shippingAddress->getTelephone(),
            'versandart' => $order->getShippingDescription(),
            'rechnungsart' => $paymentMethod,
            'total_betrag' => sprintf('%.2F', $order->getGrandTotal()),
            'currency' => $order->getOrderCurrencyCode() ?: 'CHF',
            'basket' => [],
        ];

        foreach ($order->getAllVisibleItems() as $item) {
            $requestData['basket'][] = [
                'artikel_name' => $item->getName(),
                'artikel_nr' => $item->getSku(),
                'anzahl' => (int)$item->getQtyOrdered(),
                'preis' => sprintf('%.2F', $item->getPrice()),
                'lot' => '',
                'mhd' => '',
            ];
        }

        return $requestData;
    }

    /**
     * Fetch tracking status from Promail for an order increment ID.
     *
     * @param mixed  $apiConfig Unused; kept for backward compatibility.
     * @param string $orderId
     * @return string|false|null
     */
    public function getTrackingNumber($apiConfig, string $orderId)
    {
        $url = $this->buildStatusUrl(self::TRACKING_URL, $orderId);
        $response = $this->_helper->sendCurlRequest($url, '', 'GET');

        if ($response !== false) {
            return $this->updateTracking($response, $orderId);
        }

        return false;
    }

    /**
     * Send tracking notification email to the customer.
     *
     * @param array  $trackingData
     * @param string $orderIncrementId
     * @return bool
     */
    public function getTrackingEmail(array $trackingData, string $orderIncrementId): bool
    {
        if (empty($trackingData['tracking']) || $trackingData['tracking'] === 'pending') {
            return false;
        }

        $orders = $this->getOrderIdByIncrementId($orderIncrementId);
        $orderStoreId = 0;
        $trackingData['customer_name'] = '';
        $trackingData['customer_email'] = '';
        $trackingData['formattedShippingAddress'] = '';
        $trackingData['formattedBillingAddress'] = '';

        if ($orders !== null) {
            foreach ($orders as $order) {
                $shippingAddress = $order->getShippingAddress();
                if ($shippingAddress === null) {
                    continue;
                }

                $trackingData['customer_name'] = $shippingAddress->getName();
                $trackingData['customer_email'] = $shippingAddress->getEmail();
                $orderStoreId = (int)$order->getStoreId();
                $trackingData['formattedShippingAddress'] = $this->getFormattedShippingAddress($order);
                $trackingData['formattedBillingAddress'] = $this->getFormattedBillingAddress($order);
            }
        }

        if ($trackingData['customer_email'] === '') {
            return false;
        }

        $scopeCode = (string)$orderStoreId;
        $email = $this->_helper->getConfigValue(
            'trans_email/ident_sales/email',
            ScopeInterface::SCOPE_STORE,
            $scopeCode
        );
        $name = $this->_helper->getConfigValue(
            'trans_email/ident_sales/name',
            ScopeInterface::SCOPE_STORE,
            $scopeCode
        );
        $template = $this->_helper->getConfigValue(
            'promail/email_notification/email_template_promail_trackingcode',
            ScopeInterface::SCOPE_STORE,
            $scopeCode
        );
        $emailCc = (string)$this->_helper->getConfigValue(
            'promail/email_notification/email_template_promail_trackingcode_copy_to',
            ScopeInterface::SCOPE_STORE,
            $scopeCode
        );

        try {
            $this->_inlineTranslation->suspend();
            $sender = [
                'name' => $this->_escaper->escapeHtml((string)$name),
                'email' => $this->_escaper->escapeHtml((string)$email),
            ];

            $recipients = array_filter(
                array_merge(
                    [$trackingData['customer_email']],
                    $emailCc !== '' ? explode(',', $emailCc) : []
                )
            );

            foreach ($recipients as $recipient) {
                $transport = $this->_transportBuilder
                    ->setTemplateIdentifier($template)
                    ->setTemplateOptions(
                        [
                            'area' => \Magento\Framework\App\Area::AREA_FRONTEND,
                            'store' => $orderStoreId,
                        ]
                    )
                    ->setTemplateVars(
                        [
                            'tracking_data' => [
                                'customer_name' => $trackingData['customer_name'],
                                'tracking' => $trackingData['tracking'],
                            ],
                            'formattedShippingAddress' => $trackingData['formattedShippingAddress'],
                            'formattedBillingAddress' => $trackingData['formattedBillingAddress'],
                        ]
                    )
                    ->setFrom($sender)
                    ->addTo(trim($recipient))
                    ->getTransport();

                $transport->sendMessage();
            }

            $this->_inlineTranslation->resume();

            $promailTracking = $this->_promailTrackingFactory->create();
            $promailTracking->setEntityId((int)$trackingData['entity_id']);
            $promailTracking->setData('send_tracking_email', 1);
            $this->_promailTrackingRepository->save($promailTracking);

            return true;
        } catch (\Exception $e) {
            $this->_inlineTranslation->resume();
            $this->_logger->error('Promail tracking email failed: ' . $e->getMessage());
        }

        return false;
    }

    /**
     * Persist tracking records and poll Promail for status updates.
     *
     * @param array $orders
     * @return void
     */
    protected function saveRequest(array $orders): void
    {
        foreach ($orders as $order) {
            $this->persistOrderTracking($order);
        }

        foreach ($orders as $order) {
            $this->getTrackingNumber('', $order['lieferschein_nr']);
        }
    }

    /**
     * Create a Promail tracking record for a submitted order.
     *
     * @param array $order
     * @return void
     */
    protected function persistOrderTracking(array $order): void
    {
        if ($order['lieferschein_nr'] === '') {
            return;
        }

        $promailTracking = $this->_promailTrackingFactory->create();
        $promailTracking->setOrderId($order['lieferschein_nr']);
        $promailTracking->setShippingMethod($order['versandart']);
        $promailTracking->setTotalAmount($order['total_betrag']);
        $promailTracking->setRequestData((string)json_encode($order));
        $this->_promailTrackingRepository->save($promailTracking);
    }

    /**
     * Update local tracking data from Promail API response.
     *
     * @param string $response
     * @param string $orderId
     * @return string|false|null
     */
    protected function updateTracking(string $response, string $orderId)
    {
        $response = json_decode($response, true, 512, JSON_INVALID_UTF8_SUBSTITUTE);
        $trackingStatus = false;

        if (!isset($response['order'][0])) {
            return $trackingStatus;
        }

        $status = $response['order'][0]['status'] ?? '';
        $trackingStatus = $response['order'][0]['tracking'] ?? false;

        if (!$trackingStatus) {
            return $trackingStatus;
        }

        $trackingObj = $this->_promailTrackingRepository->getByOrderId($orderId);
        foreach ($trackingObj->getItems() as $tracking) {
            $this->applyTrackingUpdate($tracking, $status, $trackingStatus);
        }

        return $trackingStatus;
    }

    /**
     * Persist tracking status from Promail API and send notification when applicable.
     *
     * @param PromailTracking $tracking
     * @param string          $status
     * @param string|false    $trackingStatus
     * @return void
     */
    protected function applyTrackingUpdate(
        PromailTracking $tracking,
        string $status,
        $trackingStatus
    ): void {
        $promailTracking = $this->_promailTrackingFactory->create();
        $promailTracking->setEntityId((int)$tracking->getData('entity_id'));
        $promailTracking->setStatus($status);
        $promailTracking->setTracking($trackingStatus);
        $this->_promailTrackingRepository->save($promailTracking);

        $trackingData = $tracking->getData();
        $trackingData['tracking'] = $trackingStatus;
        if ($trackingStatus !== 'pending' || $status === 'in progress') {
            $this->getTrackingEmail($trackingData, (string)$tracking->getData('order_id'));
        }
    }

    /**
     * Load orders by increment ID.
     *
     * @param string $incrementId
     * @return OrderInterface[]|null
     */
    public function getOrderIdByIncrementId(string $incrementId): ?array
    {
        $searchCriteria = $this->_searchCriteriaBuilder
            ->addFilter('increment_id', $incrementId)
            ->create();

        try {
            $order = $this->_orderRepository->getList($searchCriteria);
            if ($order->getTotalCount()) {
                return $order->getItems();
            }
        } catch (\Exception $exception) {
            $this->_logger->critical($exception->getMessage());
        }

        return null;
    }

    /**
     * Format shipping address for email templates.
     *
     * @param Order $order
     */
    protected function getFormattedShippingAddress(Order $order): ?string
    {
        return $order->getIsVirtual()
            ? null
            : $this->_addressRenderer->format($order->getShippingAddress(), 'html');
    }

    /**
     * Format billing address for email templates.
     *
     * @param Order $order
     */
    protected function getFormattedBillingAddress(Order $order): ?string
    {
        return $this->_addressRenderer->format($order->getBillingAddress(), 'html');
    }

    /**
     * Build Promail status API URL for an order.
     *
     * @param string $baseUrl
     * @param string $orderId
     */
    protected function buildStatusUrl(string $baseUrl, string $orderId): string
    {
        $apiConfig = $this->_helper->getConfiguration();

        return $baseUrl . '?partner='
            . rawurlencode($apiConfig['key'] . '*' . $apiConfig['privatkey'] . ':' . $apiConfig['your_email'])
            . '&lieferschein_nr=' . rawurlencode($orderId);
    }
}
