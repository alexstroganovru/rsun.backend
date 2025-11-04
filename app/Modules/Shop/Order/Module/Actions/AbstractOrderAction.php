<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions;

use Shop\Order\Module\Entities\Order;

abstract class AbstractOrderAction extends AbstractAction
{
    public function __construct(public Order $order)
    {
        parent::__construct();
    }

    public function validate(): void {}
}
