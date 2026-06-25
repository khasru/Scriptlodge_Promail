<?php
/**
 * Copyright © Scriptlodge. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace Scriptlodge\Promail\Model\ResourceModel\PromailTracking;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Scriptlodge\Promail\Model\PromailTracking;
use Scriptlodge\Promail\Model\ResourceModel\PromailTracking as PromailTrackingResource;

/**
 * Promail tracking collection.
 */
class Collection extends AbstractCollection
{
    /**
     * @inheritdoc
     */
    protected function _construct(): void
    {
        $this->_init(PromailTracking::class, PromailTrackingResource::class);
    }
}
