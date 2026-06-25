<?php
/**
 * Copyright © Scriptlodge. All rights reserved.
 * See LICENSE.txt for license details.
 */

namespace Scriptlodge\Promail\Api\Data;

/**
 * Promail product mapping data interface.
 */
interface PromailProductInterface
{
    /**#@+
     * Constants defined for keys of data array
     */
    public const ENTITY_ID = 'entity_id';
    public const PRODUCT_ID = 'product_id';
    public const SKU = 'sku';
    public const PRODUCT_TYPE = 'product_type';
    public const PROMAIL_ARTICLE_ID = 'promail_article_id';
    public const NEED_SYNC = 'need_sync';
    public const ERROR = 'error';
    public const CREATED_AT = 'created_at';
    public const UPDATED_AT = 'updated_at';
    public const TABLE_NAME = 'promail_product';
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
     * Get product ID.
     *
     * @return int
     */
    public function getProductId();

    /**
     * Set product ID.
     *
     * @param int $productId
     * @return $this
     */
    public function setProductId($productId);

    /**
     * Get SKU.
     *
     * @return string
     */
    public function getSku();

    /**
     * Set SKU.
     *
     * @param string $sku
     * @return $this
     */
    public function setSku($sku);

    /**
     * Get Promail article ID.
     *
     * @return int
     */
    public function getPromailArticleId();

    /**
     * Set Promail article ID.
     *
     * @param string $promailArticleId
     * @return $this
     */
    public function setPromailArticleId($promailArticleId);

    /**
     * Get need-sync flag.
     *
     * @return int
     */
    public function getNeedSync();

    /**
     * Set need-sync flag.
     *
     * @param int $needSync
     * @return $this
     */
    public function setNeedSync($needSync);

    /**
     * Get error message.
     *
     * @return string
     */
    public function getError();

    /**
     * Set error message.
     *
     * @param string $error
     * @return $this
     */
    public function setError($error);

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
