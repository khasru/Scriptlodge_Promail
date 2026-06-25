<?php
/**
 * Copyright © Scriptlodge. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace Scriptlodge\Promail\Cron;

use Magento\Framework\Stdlib\DateTime\DateTime;
use Scriptlodge\Promail\Model\ProcessOrder;
use Scriptlodge\Promail\Model\ResourceModel\PromailTracking\CollectionFactory as TrackingCollectionFactory;

class SendTrackingEmail
{
    /**
     * @var ProcessOrder
     */
    protected $_processOrder;

    /**
     * @var TrackingCollectionFactory
     */
    protected $_trackingCollectionFactory;

    /**
     * @var DateTime
     */
    protected $_dateTime;

    /**
     * @param ProcessOrder              $processOrder
     * @param TrackingCollectionFactory $trackingCollectionFactory
     * @param DateTime                  $dateTime
     */
    public function __construct(
        ProcessOrder $processOrder,
        TrackingCollectionFactory $trackingCollectionFactory,
        DateTime $dateTime
    ) {
        $this->_processOrder = $processOrder;
        $this->_trackingCollectionFactory = $trackingCollectionFactory;
        $this->_dateTime = $dateTime;
    }

    /**
     * Poll Promail for tracking updates and send customer emails.
     */
    public function execute(): void
    {
        $from = $this->_dateTime->gmtDate('Y-m-d 00:00:00', '-1 day');

        $collection = $this->_trackingCollectionFactory->create()
            ->addFieldToFilter('updated_at', ['gt' => $from]);

        foreach ($collection->getItems() as $trackingData) {
            $orderId = (string)$trackingData->getData('order_id');
            $tracking = $trackingData->getData('tracking');
            $sendTrackingEmail = (int)$trackingData->getData('send_tracking_email');

            if (empty($tracking) || $tracking === 'pending') {
                $this->_processOrder->getTrackingNumber('', $orderId);
            } elseif (!empty($tracking) && !$sendTrackingEmail) {
                $this->_processOrder->getTrackingEmail($trackingData->getData(), $orderId);
            }
        }
    }
}
