<?php
/**
 * Copyright © Scriptlodge. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace Scriptlodge\Promail\Model;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Model\Product;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\Api\SortOrderBuilder;
use Magento\Framework\Stdlib\DateTime\DateTime;
use Psr\Log\LoggerInterface;
use Scriptlodge\Promail\Api\PromailProductRepositoryInterface;
use Scriptlodge\Promail\Helper\Data as PromailHelper;

/**
 * Syncs Magento products to Promail.
 *
 * @codeCoverageIgnore
 */
class ProcessProduct
{
    protected const PRODUCT_URL = 'https://www.deal1.ch/PromailRESTswisstrusty_skuV1.php';
    protected const SYNC_BATCH_SIZE = 10;

    /**
     * @var PromailProductRepositoryInterface
     */
    protected $_promailProductRepository;

    /**
     * @var PromailProductFactory
     */
    protected $_promailProductFactory;

    /**
     * @var ProductRepositoryInterface
     */
    protected $_productRepository;

    /**
     * @var SearchCriteriaBuilder
     */
    protected $_searchCriteriaBuilder;

    /**
     * @var SortOrderBuilder
     */
    protected $_sortOrderBuilder;

    /**
     * @var PromailHelper
     */
    protected $_helper;

    /**
     * @var LoggerInterface
     */
    protected $_logger;

    /**
     * @var DateTime
     */
    protected $_dateTime;

    /**
     * @param ProductRepositoryInterface        $productRepository
     * @param SearchCriteriaBuilder             $searchCriteriaBuilder
     * @param SortOrderBuilder                  $sortOrderBuilder
     * @param PromailProductRepositoryInterface $promailProductRepository
     * @param PromailProductFactory             $promailProductFactory
     * @param PromailHelper                     $helper
     * @param LoggerInterface                   $logger
     * @param DateTime                          $dateTime
     */
    public function __construct(
        ProductRepositoryInterface $productRepository,
        SearchCriteriaBuilder $searchCriteriaBuilder,
        SortOrderBuilder $sortOrderBuilder,
        PromailProductRepositoryInterface $promailProductRepository,
        PromailProductFactory $promailProductFactory,
        PromailHelper $helper,
        LoggerInterface $logger,
        DateTime $dateTime
    ) {
        $this->_productRepository = $productRepository;
        $this->_searchCriteriaBuilder = $searchCriteriaBuilder;
        $this->_sortOrderBuilder = $sortOrderBuilder;
        $this->_promailProductRepository = $promailProductRepository;
        $this->_promailProductFactory = $promailProductFactory;
        $this->_helper = $helper;
        $this->_logger = $logger;
        $this->_dateTime = $dateTime;
    }

    /**
     * Queue or update a product mapping after catalog save.
     *
     * @param Product $product
     */
    public function updateProductMapStatus(Product $product): void
    {
        if (!$this->_helper->isEnabled()) {
            return;
        }

        $storeId = (int)$product->getStoreId();
        if ($storeId > 0 && !$this->_helper->isStoreAllowed($storeId)) {
            return;
        }

        try {
            $productId = $product->getId();
            $sku = $product->getSku();
            $type = $product->getTypeId();
            $dealStatus = $product->getData('deal_status');
            $dealToDate = $product->getData('deal_to_date');
            $dealFromDate = $product->getData('deal_from_date');
            $today = $this->_dateTime->gmtDate('Y-m-d H:i:s');
            $validDate = true;

            if (!empty($dealToDate)) {
                $toDate = $this->_dateTime->gmtDate('Y-m-d H:i:s', (string)$dealToDate);
                if ($today > $toDate) {
                    $validDate = false;
                }
            }

            if ($dealStatus == 0 || !$validDate) {
                $dealToDate = '';
                $dealFromDate = '';
            }

            $promailProductMaps = $this->_promailProductRepository->getBySku($sku);
            $productMapId = null;

            if ($promailProductMaps !== null && !empty($promailProductMaps->getItems())) {
                foreach ($promailProductMaps->getItems() as $productMap) {
                    $productMapId = $productMap->getId();
                }
            }

            if ($productMapId) {
                $promailProduct = $this->_promailProductFactory->create();
                $promailProduct->setId((int)$productMapId);
                $promailProduct->setData('need_sync', 1);
                $promailProduct->setData('product_id', $productId);
                $promailProduct->setData('deal_to_date', $dealToDate);
                $promailProduct->setData('deal_from_date', $dealFromDate);
                $this->savePromailProduct($promailProduct);
            } else {
                $promailProduct = $this->_promailProductFactory->create();
                $promailProduct->setProductId((string)$productId);
                $promailProduct->setSku($sku);
                $promailProduct->setProductType($type);
                $promailProduct->setData('deal_to_date', $dealToDate);
                $promailProduct->setData('deal_from_date', $dealFromDate);
                $promailProduct->setNeedSync(1);
                $this->savePromailProduct($promailProduct);
            }
        } catch (\Exception $exception) {
            $this->_logger->error('Promail product map update failed: ' . $exception->getMessage());
        }
    }

    /**
     * Persist a Promail product map record.
     *
     * @param PromailProduct $promailProduct
     */
    public function savePromailProduct(PromailProduct $promailProduct): void
    {
        $this->_promailProductRepository->save($promailProduct);
    }

    /**
     * Return product maps queued for sync.
     *
     * @return \Magento\Framework\Api\SearchResultsInterface
     */
    public function getProductMapData()
    {
        $this->_searchCriteriaBuilder->addFilter('need_sync', 1, 'eq');
        $this->_searchCriteriaBuilder->setPageSize(self::SYNC_BATCH_SIZE)->setCurrentPage(1);
        $this->_sortOrderBuilder->setField('updated_at')->setDirection('ASC')->create();
        $searchCriteria = $this->_searchCriteriaBuilder->create();

        return $this->_promailProductRepository->getList($searchCriteria);
    }

    /**
     * Return product maps filtered by a deal date field.
     *
     * @param string $field
     * @return \Magento\Framework\Api\SearchResultsInterface
     */
    public function getProductMapDataByfield(string $field = '')
    {
        $today = $this->_dateTime->gmtDate('Y-m-d H:i:s');
        $zeroDate = $this->_dateTime->gmtDate('Y-m-d H:i:s', '-2 days');

        $this->_searchCriteriaBuilder->addFilter($field, $today, 'lteq');
        $this->_searchCriteriaBuilder->addFilter($field, $zeroDate, 'gteq');
        $this->_searchCriteriaBuilder->setPageSize(self::SYNC_BATCH_SIZE)->setCurrentPage(1);
        $this->_sortOrderBuilder->setField('updated_at')->setDirection('ASC')->create();
        $searchCriteria = $this->_searchCriteriaBuilder->create();

        return $this->_promailProductRepository->getList($searchCriteria);
    }

    /**
     * Load catalog products for the given SKUs.
     *
     * @param string[] $skus
     * @return \Magento\Catalog\Api\Data\ProductInterface[]
     */
    public function getProductsBySkus(array $skus): array
    {
        $this->_searchCriteriaBuilder->addFilter('sku', $skus, 'in');
        $this->_searchCriteriaBuilder->setPageSize(self::SYNC_BATCH_SIZE)->setCurrentPage(1);
        $searchCriteria = $this->_searchCriteriaBuilder->create();

        return $this->_productRepository->getList($searchCriteria)->getItems();
    }

    /**
     * Send product SKUs to Promail API.
     *
     * @param string[] $productSkus
     * @return bool
     */
    public function sendProductToPromail(array $productSkus = []): bool
    {
        if (!$this->_helper->isEnabled() || $productSkus === []) {
            return false;
        }

        $apiConfig = $this->_helper->getConfiguration();
        $apiConfig['api_name'] = 'swisstrusty_sku';

        $products = $this->getProductsBySkus($productSkus);
        $productArray = $this->makeProductData($products);

        if ($productArray === null || $productArray === []) {
            return false;
        }

        $orderRequestData = [
            'partner' => array_merge($apiConfig, ['skus' => $productArray]),
        ];

        $response = $this->_helper->sendCurlRequest(
            self::PRODUCT_URL,
            (string)json_encode($orderRequestData),
            'POST'
        );

        if ($response !== false) {
            $this->updateProductMap($productSkus);

            return true;
        }

        return false;
    }

    /**
     * Build Promail product payload from catalog products.
     *
     * @param \Magento\Catalog\Api\Data\ProductInterface[] $products
     * @return array<int, array<string, mixed>>|null
     */
    public function makeProductData(array $products): ?array
    {
        if ($products === []) {
            return null;
        }

        $skusData = [];

        foreach ($products as $product) {
            if ($product->getTypeId() === 'configurable') {
                continue;
            }

            $productData = [
                'sku' => $product->getSku(),
                'name' => $product->getName(),
                'price' => sprintf('%0.2f', $product->getFinalPrice()),
                'uvp' => $product->getPrice(),
                'swisstrusty' => 'y',
                'category' => 'Essen',
                'gender' => 'Alle',
                'shopurl' => $product->getProductUrl(),
            ];

            $i = 0;
            foreach ($product->getMediaGalleryImages() as $image) {
                if ($i > 0) {
                    $productData['image' . $i] = $image->getUrl();
                } else {
                    $productData['image'] = $image->getUrl();
                }

                $i++;
            }

            $skusData[] = $productData;
        }

        return $skusData;
    }

    /**
     * Mark product maps as synced after successful API call.
     *
     * @param string[] $productSkus
     */
    protected function updateProductMap(array $productSkus): void
    {
        try {
            foreach ($productSkus as $productSku) {
                $promailProductMaps = $this->_promailProductRepository->getBySku($productSku);
                if ($promailProductMaps === null || empty($promailProductMaps->getItems())) {
                    continue;
                }

                foreach ($promailProductMaps->getItems() as $productMap) {
                    $promailProduct = $this->_promailProductFactory->create();
                    $promailProduct->setId((int)$productMap->getId());
                    $promailProduct->setData('need_sync', 0);
                    $this->savePromailProduct($promailProduct);
                }
            }
        } catch (\Exception $exception) {
            $this->_logger->error('Promail product map sync failed: ' . $exception->getMessage());
        }
    }
}
