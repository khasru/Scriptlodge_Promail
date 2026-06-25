<?php
/**
 * Copyright © Scriptlodge. All rights reserved.
 * See LICENSE.txt for license details.
 */

namespace Scriptlodge\Promail\Api\Data;

use Magento\Framework\Api\SearchResultsInterface;

/**
 * Search results for Promail product repository list operations.
 */
interface PromailProductResultsInterface extends SearchResultsInterface
{
    /**
     * Get Promail product items.
     *
     * @return PromailProductInterface[]
     */
    public function getItems();

    /**
     * Set Promail product items.
     *
     * @param PromailProductInterface[] $items
     * @return $this
     */
    public function setItems(array $items);
}
