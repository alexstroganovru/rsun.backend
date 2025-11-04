<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Actions\Coupon;

use Shop\Basket\Module\Data\BasketCoupon\CancelBasketCouponData;
use Shop\Basket\Module\Entities\Basket;

final class CancelBasketCouponAction extends AbstractBasketCouponAction
{
    public function __construct(
        public Basket $basket,
        public CancelBasketCouponData $data
    ) {
        parent::__construct($basket);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->coupon()->deleteByCouponId($this->basket, $this->data->couponId);
    }
}
