<?php
/**
 * Copyright © Scriptlodge. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace Scriptlodge\Promail\Model;

use Scriptlodge\Promail\Api\Data\PromailTrackingInterface;

class PromailTracking extends \Magento\Framework\Model\AbstractModel implements
    PromailTrackingInterface
{
    /**
     * Initialize resource model.
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(\Scriptlodge\Promail\Model\ResourceModel\PromailTracking::class);
    }

    /**
     * @inheritDoc
     */
    public function getEntityId()
    {
        return $this->_getData(PromailTrackingInterface::ENTITY_ID);
    }

    /**
     * @inheritDoc
     */
    public function setEntityId($entityId)
    {
        $this->setData(PromailTrackingInterface::ENTITY_ID, $entityId);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getOrderId()
    {
        return $this->_getData(PromailTrackingInterface::ORDER_ID);
    }

    /**
     * @inheritDoc
     */
    public function setOrderId($orderId)
    {
        $this->setData(PromailTrackingInterface::ORDER_ID, $orderId);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getShippingMethod()
    {
        return $this->_getData(PromailTrackingInterface::SHIPPING_METHOD);
    }

    /**
     * @inheritDoc
     */
    public function setShippingMethod($shippingMethod)
    {
        $this->setData(PromailTrackingInterface::SHIPPING_METHOD, $shippingMethod);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getTracking()
    {
        return $this->_getData(PromailTrackingInterface::TRACKING);
    }

    /**
     * @inheritDoc
     */
    public function setTracking($tracking)
    {
        $this->setData(PromailTrackingInterface::TRACKING, $tracking);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getTotalAmount()
    {
        return $this->_getData(PromailTrackingInterface::TOTAL_AMOUNT);
    }

    /**
     * @inheritDoc
     */
    public function setTotalAmount($totalAmount)
    {
        $this->setData(PromailTrackingInterface::TOTAL_AMOUNT, $totalAmount);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getStatus()
    {
        return $this->_getData(PromailTrackingInterface::STATUS);
    }

    /**
     * @inheritDoc
     */
    public function setStatus($status)
    {
        $this->setData(PromailTrackingInterface::STATUS, $status);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getCreatedAt()
    {
        return $this->_getData(PromailTrackingInterface::CREATED_AT);
    }

    /**
     * @inheritDoc
     */
    public function setCreatedAt($createdAt)
    {
        $this->setData(PromailTrackingInterface::CREATED_AT, $createdAt);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getUpdatedAt()
    {
        return $this->_getData(PromailTrackingInterface::UPDATED_AT);
    }

    /**
     * @inheritDoc
     */
    public function setUpdatedAt($updatedAt)
    {
        $this->setData(PromailTrackingInterface::UPDATED_AT, $updatedAt);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getStoreId()
    {
        return $this->_getData(PromailTrackingInterface::STORE_ID);
    }

    /**
     * @inheritDoc
     */
    public function setStoreId($storeId)
    {
        $this->setData(PromailTrackingInterface::STORE_ID, $storeId);

        return $this;
    }
}
