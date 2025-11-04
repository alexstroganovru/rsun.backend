<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Actions\Coupon;

use Shop\Basket\Module\Exceptions\Rule\Basket\BasketIsEmpty;

final class ClearBasketCouponListAction extends AbstractBasketCouponAction
{
    public function handle(): void
    {
        try {
            $this->validate();
        } catch (BasketIsEmpty) {
            // ---
        }

        $this->repository->coupon()->deleteAll($this->basket);
    }
}
