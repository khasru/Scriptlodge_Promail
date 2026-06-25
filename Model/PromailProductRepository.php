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
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Scriptlodge\Promail\Api\Data\PromailProductInterface;
use Scriptlodge\Promail\Api\Data\PromailProductResultsInterfaceFactory;
use Scriptlodge\Promail\Api\PromailProductRepositoryInterface;
use Scriptlodge\Promail\Model\ResourceModel\PromailProduct as ResourcePromailProduct;
use Scriptlodge\Promail\Model\ResourceModel\PromailProduct\CollectionFactory;

class PromailProductRepository implements PromailProductRepositoryInterface
{
    /**
     * @var PromailProductInterface[]
     */
    protected $_instances = [];

    /**
     * @var ResourcePromailProduct
     */
    protected $_resourcePromailProduct;

    /**
     * @var PromailProductFactory
     */
    protected $_promailProductFactory;

    /**
     * @var DataObjectHelper
     */
    protected $_dataObjectHelper;

    /**
     * @var CollectionFactory
     */
    protected $_collectionFactory;

    /**
     * @var PromailProductResultsInterfaceFactory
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
     * @param ResourcePromailProduct                $resourcePromailProduct
     * @param CollectionFactory                     $collectionFactory
     * @param DataObjectHelper                      $dataObjectHelper
     * @param PromailProductFactory                 $promailProductFactory
     * @param PromailProductResultsInterfaceFactory $searchResultsFactory
     * @param JoinProcessorInterface                $extensionAttributesJoinProcessor
     * @param CollectionProcessorInterface          $collectionProcessor
     */
    public function __construct(
        ResourcePromailProduct $resourcePromailProduct,
        CollectionFactory $collectionFactory,
        DataObjectHelper $dataObjectHelper,
        PromailProductFactory $promailProductFactory,
        PromailProductResultsInterfaceFactory $searchResultsFactory,
        JoinProcessorInterface $extensionAttributesJoinProcessor,
        CollectionProcessorInterface $collectionProcessor
    ) {
        $this->_resourcePromailProduct = $resourcePromailProduct;
        $this->_collectionFactory = $collectionFactory;
        $this->_promailProductFactory = $promailProductFactory;
        $this->_dataObjectHelper = $dataObjectHelper;
        $this->_searchResultsFactory = $searchResultsFactory;
        $this->_extensionAttributesJoinProcessor = $extensionAttributesJoinProcessor;
        $this->_collectionProcessor = $collectionProcessor;
    }

    /**
     * @inheritdoc
     */
    public function save(PromailProductInterface $promailProduct)
    {
        try {
            $this->_resourcePromailProduct->save($promailProduct);

            return $promailProduct;
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(
                __(
                    'Could not save the Promail Product: %1',
                    $exception->getMessage()
                )
            );
        }
    }

    /**
     * @inheritdoc
     */
    public function update(PromailProductInterface $promailProduct)
    {
        try {
            $this->_resourcePromailProduct->save($promailProduct);

            return $promailProduct;
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(
                __(
                    'Could not save the Promail product: %1',
                    $exception->getMessage()
                )
            );
        }
    }

    /**
     * @inheritdoc
     */
    public function get($promailMapId)
    {
        if (!isset($this->_instances[$promailMapId])) {
            $promailProduct = $this->_promailProductFactory->create();
            $promailProduct->load($promailMapId);
            if (!$promailProduct->getId()) {
                throw NoSuchEntityException::singleField('id', $promailMapId);
            }

            $this->_instances[$promailMapId] = $promailProduct;
        }

        return $this->_instances[$promailMapId];
    }

    /**
     * Load product maps by Magento product ID.
     *
     * @param mixed $productId
     */
    public function getByProductId($productId)
    {
        $collection = $this->_collectionFactory->create();
        $collection->addFieldToFilter(PromailProductInterface::PRODUCT_ID, $productId);

        if (empty($collection->getItems())) {
            return null;
        }

        $searchResults = $this->_searchResultsFactory->create();
        $searchResults->setItems($collection->getItems());

        return $searchResults;
    }

    /**
     * Load product maps by SKU.
     *
     * @param mixed $sku
     */
    public function getBySku($sku)
    {
        $collection = $this->_collectionFactory->create();
        $collection->addFieldToFilter(PromailProductInterface::SKU, $sku);

        if (empty($collection->getItems())) {
            return null;
        }

        $searchResults = $this->_searchResultsFactory->create();
        $searchResults->setItems($collection->getItems());

        return $searchResults;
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
