<?php
/**
 * Copyright © Scriptlodge. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace Scriptlodge\Promail\Model;

use Magento\Framework\Api\DataObjectHelper;
use Magento\Framework\Api\ExtensionAttribute\JoinProcessorInterface;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Scriptlodge\Promail\Api\Data\PromailTrackingInterface;
use Scriptlodge\Promail\Api\Data\PromailTrackingResultsInterfaceFactory;
use Scriptlodge\Promail\Api\PromailTrackingRepositoryInterface;
use Scriptlodge\Promail\Model\ResourceModel\PromailTracking as ResourcePromailTracking;
use Scriptlodge\Promail\Model\ResourceModel\PromailTracking\CollectionFactory;

class PromailTrackingRepository implements PromailTrackingRepositoryInterface
{
    /**
     * @var PromailTrackingInterface[]
     */
    protected $_instances = [];

    /**
     * @var ResourcePromailTracking
     */
    protected $_resourcePromailTracking;

    /**
     * @var PromailTrackingFactory
     */
    protected $_promailTrackingFactory;

    /**
     * @var DataObjectHelper
     */
    protected $_dataObjectHelper;

    /**
     * @var CollectionFactory
     */
    protected $_collectionFactory;

    /**
     * @var PromailTrackingResultsInterfaceFactory
     */
    protected $_searchResultsFactory;

    /**
     * @var JoinProcessorInterface
     */
    protected $_extensionAttributesJoinProcessor;

    /**
     * @var CollectionProcessorInterface
     */
    protected $_collectionProcessor;

    /**
     * @param ResourcePromailTracking                $resourcePromailTracking
     * @param CollectionFactory                      $collectionFactory
     * @param DataObjectHelper                       $dataObjectHelper
     * @param PromailTrackingFactory                 $promailTrackingFactory
     * @param PromailTrackingResultsInterfaceFactory $searchResultsFactory
     * @param JoinProcessorInterface                 $extensionAttributesJoinProcessor
     * @param CollectionProcessorInterface           $collectionProcessor
     */
    public function __construct(
        ResourcePromailTracking $resourcePromailTracking,
        CollectionFactory $collectionFactory,
        DataObjectHelper $dataObjectHelper,
        PromailTrackingFactory $promailTrackingFactory,
        PromailTrackingResultsInterfaceFactory $searchResultsFactory,
        JoinProcessorInterface $extensionAttributesJoinProcessor,
        CollectionProcessorInterface $collectionProcessor
    ) {
        $this->_resourcePromailTracking = $resourcePromailTracking;
        $this->_collectionFactory = $collectionFactory;
        $this->_promailTrackingFactory = $promailTrackingFactory;
        $this->_dataObjectHelper = $dataObjectHelper;
        $this->_searchResultsFactory = $searchResultsFactory;
        $this->_extensionAttributesJoinProcessor = $extensionAttributesJoinProcessor;
        $this->_collectionProcessor = $collectionProcessor;
    }

    /**
     * @inheritdoc
     */
    public function save(PromailTrackingInterface $promailTracking)
    {
        try {
            $this->_resourcePromailTracking->save($promailTracking);

            return $promailTracking;
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(
                __(
                    'Could not save the Promail Tracking: %1',
                    $exception->getMessage()
                )
            );
        }
    }

    /**
     * @inheritdoc
     */
    public function update(PromailTrackingInterface $promailTracking)
    {
        try {
            $this->_resourcePromailTracking->save($promailTracking);

            return $promailTracking;
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(
                __(
                    'Could not save the Promail Tracking: %1',
                    $exception->getMessage()
                )
            );
        }
    }

    /**
     * @inheritdoc
     */
    public function get($promailTrackingId)
    {
        if (!isset($this->_instances[$promailTrackingId])) {
            $promailTracking = $this->_promailTrackingFactory->create();
            $promailTracking->load($promailTrackingId);
            if (!$promailTracking->getId()) {
                throw NoSuchEntityException::singleField('id', $promailTrackingId);
            }

            $this->_instances[$promailTrackingId] = $promailTracking;
        }

        return $this->_instances[$promailTrackingId];
    }

    /**
     * @inheritdoc
     */
    public function getByOrderId($orderId)
    {
        $searchResults = $this->_searchResultsFactory->create();
        $collection = $this->_collectionFactory->create();
        $collection->addFieldToFilter(PromailTrackingInterface::ORDER_ID, $orderId);
        $searchResults->setItems($collection->getItems());

        return $searchResults;
    }

    /**
     * Delete Promail tracking record.
     *
     * @param PromailTrackingInterface $promailTracking
     * @return bool
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function delete(PromailTrackingInterface $promailTracking)
    {
        try {
            $this->_resourcePromailTracking->delete($promailTracking);
        } catch (\Exception $exception) {
            throw new CouldNotDeleteException(
                __(
                    'Could not delete the %2 Promail Tracking: %1',
                    $exception->getMessage(),
                    $promailTracking->getId()
                )
            );
        }

        unset($this->_instances[$promailTracking->getId()]);

        return true;
    }

    /**
     * Delete Promail tracking record by ID.
     *
     * @param string $promailTrackingId
     * @return bool
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function deleteById($promailTrackingId)
    {
        return $this->delete($this->get($promailTrackingId));
    }

    /**
     * @inheritdoc
     */
    public function getList(SearchCriteriaInterface $searchCriteria)
    {
        $searchResults = $this->_searchResultsFactory->create();
        $searchResults->setSearchCriteria($searchCriteria);

        $collection = $this->_collectionFactory->create();
        $this->_collectionProcessor->process($searchCriteria, $collection);

        $searchResults->setTotalCount($collection->getSize());
        $searchResults->setItems($collection->getItems());

        return $searchResults;
    }
}
