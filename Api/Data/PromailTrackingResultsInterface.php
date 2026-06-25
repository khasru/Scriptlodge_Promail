<?php
/**
 * Copyright © Scriptlodge. All rights reserved.
 * See LICENSE.txt for license details.
 */

namespace Scriptlodge\Promail\Api\Data;

use Magento\Framework\Api\SearchResultsInterface;

/**
 * Search results for Promail tracking repository list operations.
 */
interface PromailTrackingResultsInterface extends SearchResultsInterface
{
    /**
     * Get Promail tracking items.
     *
     * @return PromailTrackingInterface[]
     */
    public function getItems();

    /**
     * Set Promail tracking items.
     *
     * @param PromailTrackingInterface[] $items
     * @return $this
     */
    public function setItems(array $items);
}
