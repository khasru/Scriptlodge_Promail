<?php
/**
 * Copyright © Scriptlodge. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace Scriptlodge\Promail\Model;

use Magento\Framework\Api\SearchResults;
use Scriptlodge\Promail\Api\Data\PromailProductResultsInterface;

/**
 * Search results container for Promail product repository list operations.
 */
class PromailProductSearchResults extends SearchResults implements PromailProductResultsInterface
{
    /**
     * @inheritdoc
     */
    public function getItems()
    {
        return $this->_get(self::KEY_ITEMS) === null ? [] : $this->_get(self::KEY_ITEMS);
    }

    /**
     * @inheritdoc
     */
    public function setItems(array $items)
    {
        return $this->setData(self::KEY_ITEMS, $items);
    }
}
