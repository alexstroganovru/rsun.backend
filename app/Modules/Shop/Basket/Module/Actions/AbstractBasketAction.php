<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Actions;

use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Exceptions\Rule\Basket\BasketDisableChange;

abstract class AbstractBasketAction extends AbstractAction
{
    public function __construct(public Basket $basket)
    {
        parent::__construct();
    }

    public function validate(): void
    {
        $this->basket->has_order && throw new BasketDisableChange();
    }
}
