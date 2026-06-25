<?php
/**
 * Copyright © Scriptlodge. All rights reserved.
 * See LICENSE.txt for license details.
 */

namespace Scriptlodge\Promail\Api\Data;

/**
 * Promail order tracking data interface.
 */
interface PromailTrackingInterface
{
    /**#@+
     * Constants defined for keys of data array
     */
    public const ENTITY_ID = 'entity_id';
    public const ORDER_ID = 'order_id';
    public const TRACKING = 'tracking';
    public const SHIPPING_METHOD = 'shipping_method';
    public const TOTAL_AMOUNT = 'total_amount';
    public const STORE_ID = 'store_id';
    public const STATUS = 'status';
    public const CREATED_AT = 'created_at';
    public const UPDATED_AT = 'updated_at';
    public const TABLE_NAME = 'promail_order_tracking';
    /**#@-*/

    /**
     * Get entity ID.
     *
     * @return int|null
     */
    public function getEntityId();

    /**
     * Set entity ID.
     *
     * @param int $entityId
     * @return $this
     */
    public function setEntityId($entityId);

    /**
     * Get order ID.
     *
     * @return int
     */
    public function getOrderId();

    /**
     * Set order ID.
     *
     * @param int $orderId
     * @return $this
     */
    public function setOrderId($orderId);

    /**
     * Get shipping method.
     *
     * @return string
     */
    public function getShippingMethod();

    /**
     * Set shipping method.
     *
     * @param string $shippingMethod
     * @return $this
     */
    public function setShippingMethod($shippingMethod);

    /**
     * Get tracking number.
     *
     * @return string
     */
    public function getTracking();

    /**
     * Set tracking number.
     *
     * @param string $tracking
     * @return $this
     */
    public function setTracking($tracking);

    /**
     * Get total amount.
     *
     * @return string
     */
    public function getTotalAmount();

    /**
     * Set total amount.
     *
     * @param string $totalAmount
     * @return $this
     */
    public function setTotalAmount($totalAmount);

    /**
     * Get store ID.
     *
     * @return string
     */
    public function getStoreId();

    /**
     * Set store ID.
     *
     * @param string $storeId
     * @return $this
     */
    public function setStoreId($storeId);

    /**
     * Get status.
     *
     * @return string
     */
    public function getStatus();

    /**
     * Set status.
     *
     * @param string $status
     * @return $this
     */
    public function setStatus($status);

    /**
     * Get created-at timestamp.
     *
     * @return string
     */
    public function getCreatedAt();

    /**
     * Set created-at timestamp.
     *
     * @param string $createdAt
     * @return $this
     */
    public function setCreatedAt($createdAt);

    /**
     * Get updated-at timestamp.
     *
     * @return string
     */
    public function getUpdatedAt();

    /**
     * Set updated-at timestamp.
     *
     * @param string $updatedAt
     * @return $this
     */
    public function setUpdatedAt($updatedAt);
}
