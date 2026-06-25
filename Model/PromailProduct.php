<?php
/**
 * Copyright © Scriptlodge. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace Scriptlodge\Promail\Model;

use Scriptlodge\Promail\Api\Data\PromailProductInterface;

class PromailProduct extends \Magento\Framework\Model\AbstractModel implements
    PromailProductInterface
{
    /**
     * Initialize resource model.
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(\Scriptlodge\Promail\Model\ResourceModel\PromailProduct::class);
    }

    /**
     * @inheritDoc
     */
    public function getEntityId()
    {
        return $this->_getData(PromailProductInterface::ENTITY_ID);
    }

    /**
     * @inheritDoc
     */
    public function setEntityId($entityId)
    {
        $this->setData(PromailProductInterface::ENTITY_ID, $entityId);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getProductId()
    {
        return $this->_getData(PromailProductInterface::PRODUCT_ID);
    }

    /**
     * @inheritDoc
     */
    public function setProductId($productId)
    {
        $this->setData(PromailProductInterface::PRODUCT_ID, $productId);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getSku()
    {
        return $this->_getData(PromailProductInterface::SKU);
    }

    /**
     * @inheritDoc
     */
    public function setSku($sku)
    {
        $this->setData(PromailProductInterface::SKU, $sku);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getPromailArticleId()
    {
        return $this->_getData(PromailProductInterface::PROMAIL_ARTICLE_ID);
    }

    /**
     * @inheritDoc
     */
    public function setPromailArticleId($promailArticleId)
    {
        $this->setData(PromailProductInterface::PROMAIL_ARTICLE_ID, $promailArticleId);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getNeedSync()
    {
        return $this->_getData(PromailProductInterface::NEED_SYNC);
    }

    /**
     * @inheritDoc
     */
    public function setNeedSync($needSync)
    {
        $this->setData(PromailProductInterface::NEED_SYNC, $needSync);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getProductType()
    {
        return $this->_getData(PromailProductInterface::PRODUCT_TYPE);
    }

    /**
     * @inheritDoc
     */
    public function setProductType($productType)
    {
        $this->setData(PromailProductInterface::PRODUCT_TYPE, $productType);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getCreatedAt()
    {
        return $this->_getData(PromailProductInterface::CREATED_AT);
    }

    /**
     * @inheritDoc
     */
    public function setCreatedAt($createdAt)
    {
        $this->setData(PromailProductInterface::CREATED_AT, $createdAt);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getUpdatedAt()
    {
        return $this->_getData(PromailProductInterface::UPDATED_AT);
    }

    /**
     * @inheritDoc
     */
    public function setUpdatedAt($updatedAt)
    {
        $this->setData(PromailProductInterface::UPDATED_AT, $updatedAt);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getError()
    {
        return $this->_getData(PromailProductInterface::ERROR);
    }

    /**
     * @inheritDoc
     */
    public function setError($error)
    {
        $this->setData(PromailProductInterface::ERROR, $error);

        return $this;
    }
}
