<?php
/**
 * Copyright © Scriptlodge. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace Scriptlodge\Promail\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Scriptlodge\Promail\Model\ProcessProduct;

class CatalogProductSaveAfterObserver implements ObserverInterface
{
    /**
     * @var ProcessProduct
     */
    protected $_processProduct;

    /**
     * @param ProcessProduct $processProduct
     */
    public function __construct(ProcessProduct $processProduct)
    {
        $this->_processProduct = $processProduct;
    }

    /**
     * @inheritdoc
     */
    public function execute(Observer $observer): void
    {
        $product = $observer->getEvent()->getProduct();
        if ($product) {
            $this->_processProduct->updateProductMapStatus($product);
        }
    }
}
