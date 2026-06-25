<?php
/**
 * Copyright © Scriptlodge. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace Scriptlodge\Promail\Cron;

use Scriptlodge\Promail\Model\ProcessProduct;
use Scriptlodge\Promail\Model\PromailProductFactory;

class SyncProducts
{
    /**
     * @var ProcessProduct
     */
    protected $_processProduct;

    /**
     * @var PromailProductFactory
     */
    protected $_promailProductFactory;

    /**
     * @param ProcessProduct        $processProduct
     * @param PromailProductFactory $promailProductFactory
     */
    public function __construct(
        ProcessProduct $processProduct,
        PromailProductFactory $promailProductFactory
    ) {
        $this->_processProduct = $processProduct;
        $this->_promailProductFactory = $promailProductFactory;
    }

    /**
     * Sync queued products to Promail.
     */
    public function execute(): void
    {
        $productMap = $this->_processProduct->getProductMapData()->getItems();
        $productSkus = [];

        foreach ($productMap as $item) {
            $productSkus[] = $item->getSku();
        }

        if ($productSkus !== []) {
            $this->_processProduct->sendProductToPromail($productSkus);
        }

        $this->checkDealdate();
    }

    /**
     * Re-queue products whose deal dates have passed or started.
     */
    public function checkDealdate(): void
    {
        $productMaps = $this->_processProduct->getProductMapDataByfield('deal_to_date')->getItems();
        foreach ($productMaps as $productMap) {
            $promailProduct = $this->_promailProductFactory->create();
            $promailProduct->setId((int)$productMap->getId());
            $promailProduct->setData('need_sync', 1);
            $promailProduct->setData('deal_to_date', '');
            $this->_processProduct->savePromailProduct($promailProduct);
        }

        $productFromMaps = $this->_processProduct->getProductMapDataByfield('deal_from_date')->getItems();
        foreach ($productFromMaps as $productMap) {
            $promailProduct = $this->_promailProductFactory->create();
            $promailProduct->setId((int)$productMap->getId());
            $promailProduct->setData('need_sync', 1);
            $promailProduct->setData('deal_from_date', '');
            $this->_processProduct->savePromailProduct($promailProduct);
        }
    }
}
