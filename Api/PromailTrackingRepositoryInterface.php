<?php
/**
 * Copyright © Scriptlodge. All rights reserved.
 * See LICENSE.txt for license details.
 */

namespace Scriptlodge\Promail\Api;

use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Scriptlodge\Promail\Api\Data\PromailTrackingInterface;
use Scriptlodge\Promail\Api\Data\PromailTrackingResultsInterface;

/**
 * Promail tracking repository.
 */
interface PromailTrackingRepositoryInterface
{
    /**
     * Save Promail tracking record.
     *
     * @param PromailTrackingInterface $promailTracking
     * @return PromailTrackingInterface
     * @throws LocalizedException
     */
    public function save(PromailTrackingInterface $promailTracking);

    /**
     * Update Promail tracking record.
     *
     * @param PromailTrackingInterface $promailTracking
     * @return PromailTrackingInterface
     * @throws LocalizedException
     */
    public function update(PromailTrackingInterface $promailTracking);

    /**
     * Retrieve Promail tracking record by ID.
     *
     * @param int $promailTrackingId
     * @return PromailTrackingInterface
     * @throws LocalizedException
     */
    public function get($promailTrackingId);

    /**
     * Retrieve Promail tracking records by order increment ID.
     *
     * @param string $orderId
     * @return PromailTrackingResultsInterface
     * @throws LocalizedException
     */
    public function getByOrderId($orderId);

    /**
     * Retrieve Promail tracking records matching the specified criteria.
     *
     * @param SearchCriteriaInterface $searchCriteria
     * @return PromailTrackingResultsInterface
     * @throws LocalizedException
     */
    public function getList(SearchCriteriaInterface $searchCriteria);

    /**
     * Delete Promail tracking record.
     *
     * @param PromailTrackingInterface $promailTracking
     * @return bool
     * @throws LocalizedException
     */
    public function delete(PromailTrackingInterface $promailTracking);

    /**
     * Delete Promail tracking record by ID.
     *
     * @param string $promailTrackingId
     * @return bool
     * @throws NoSuchEntityException
     * @throws LocalizedException
     */
    public function deleteById($promailTrackingId);
}
