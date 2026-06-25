<?php
/**
 * Copyright © Scriptlodge. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace Scriptlodge\Promail\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;
use Magento\Store\Model\ResourceModel\Store\CollectionFactory as StoreCollectionFactory;

class StoreView implements OptionSourceInterface
{
    /**
     * @var StoreCollectionFactory
     */
    protected $_storeCollectionFactory;

    /**
     * @param StoreCollectionFactory $storeCollectionFactory
     */
    public function __construct(StoreCollectionFactory $storeCollectionFactory)
    {
        $this->_storeCollectionFactory = $storeCollectionFactory;
    }

    /**
     * @inheritdoc
     */
    public function toOptionArray(): array
    {
        $collection = $this->_storeCollectionFactory->create();
        $options = [];

        foreach ($collection as $store) {
            $website = $store->getWebsite();
            $websiteName = $website ? $website->getName() : '';
            $label = $websiteName !== ''
                ? $websiteName . ' — ' . $store->getName()
                : (string)$store->getName();

            $options[] = [
                'value' => (string)$store->getId(),
                'label' => $label,
            ];
        }

        return $options;
    }
}
