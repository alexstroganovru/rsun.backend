<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Actions\Coupon;

use Shop\Basket\Module\Actions\AbstractBasketAction;
use Shop\Basket\Module\Exceptions\Rule\Basket\BasketIsEmpty;

abstract class AbstractBasketCouponAction extends AbstractBasketAction
{
    public function validate(): void
    {
        parent::validate();

        $this->basket->productList->isEmpty() && throw new BasketIsEmpty();
    }
}
