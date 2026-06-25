<?php
/**
 * Copyright © Scriptlodge. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace Scriptlodge\Promail\Cron;

use Scriptlodge\Promail\Model\ProcessOrder;

class SyncOrders
{
    /**
     * @var ProcessOrder
     */
    protected $_processOrder;

    /**
     * @param ProcessOrder $processOrder
     */
    public function __construct(ProcessOrder $processOrder)
    {
        $this->_processOrder = $processOrder;
    }

    /**
     * Submit orders to Promail.
     */
    public function execute(): void
    {
        $this->_processOrder->sendOrderToPromail();
    }
}
