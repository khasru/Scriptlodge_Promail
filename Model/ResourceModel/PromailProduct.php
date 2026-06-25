<?php
/**
 * Copyright © Scriptlodge. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace Scriptlodge\Promail\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;
use Magento\Framework\Model\ResourceModel\Db\Context;
use Magento\Framework\Stdlib\DateTime\DateTime;
use Scriptlodge\Promail\Api\Data\PromailProductInterface;

/**
 * Promail product mapping resource model.
 */
class PromailProduct extends AbstractDb
{
    /**
     * @var DateTime
     */
    protected $_date;

    /**
     * @param Context  $context
     * @param DateTime $date
     */
    public function __construct(
        Context $context,
        DateTime $date
    ) {
        $this->_date = $date;
        parent::__construct($context);
    }

    /**
     * @inheritdoc
     */
    protected function _construct(): void
    {
        $this->_init(PromailProductInterface::TABLE_NAME, PromailProductInterface::ENTITY_ID);
    }
}
