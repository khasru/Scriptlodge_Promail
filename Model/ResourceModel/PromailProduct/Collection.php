<?php
/**
 * Copyright © Scriptlodge. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace Scriptlodge\Promail\Model\ResourceModel\PromailProduct;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Scriptlodge\Promail\Model\PromailProduct;
use Scriptlodge\Promail\Model\ResourceModel\PromailProduct as PromailProductResource;

/**
 * Promail product mapping collection.
 */
class Collection extends AbstractCollection
{
    /**
     * @inheritdoc
     */
    protected function _construct(): void
    {
        $this->_init(PromailProduct::class, PromailProductResource::class);
    }
}
