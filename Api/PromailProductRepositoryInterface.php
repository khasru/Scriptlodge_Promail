<?php
/**
 * Copyright © Scriptlodge. All rights reserved.
 * See LICENSE.txt for license details.
 */

namespace Scriptlodge\Promail\Api;

use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\LocalizedException;
use Scriptlodge\Promail\Api\Data\PromailProductInterface;
use Scriptlodge\Promail\Api\Data\PromailProductResultsInterface;

/**
 * Promail product mapping repository.
 */
interface PromailProductRepositoryInterface
{
    /**
     * Save Promail product mapping.
     *
     * @param PromailProductInterface $promailProductInterface
     * @return PromailProductInterface
     * @throws LocalizedException
     */
    public function save(PromailProductInterface $promailProductInterface);

    /**
     * Update Promail product mapping.
     *
     * @param PromailProductInterface $promailProductInterface
     * @return PromailProductInterface
     * @throws LocalizedException
     */
    public function update(PromailProductInterface $promailProductInterface);

    /**
     * Retrieve Promail product mapping by entity ID.
     *
     * @param int $entityId
     * @return PromailProductInterface
     * @throws LocalizedException
     */
    public function get($entityId);

    /**
     * Retrieve Promail product mappings by Magento product ID.
     *
     * @param int $productId
     * @return PromailProductResultsInterface|null
     * @throws LocalizedException
     */
    public function getByProductId($productId);

    /**
     * Retrieve Promail product mappings by SKU.
     *
     * @param string $sku
     * @return PromailProductResultsInterface|null
     * @throws LocalizedException
     */
    public function getBySku($sku);

    /**
     * Retrieve Promail product mappings matching the specified criteria.
     *
     * @param SearchCriteriaInterface $searchCriteria
     * @return PromailProductResultsInterface
     * @throws LocalizedException
     */
    public function getList(SearchCriteriaInterface $searchCriteria);
}
