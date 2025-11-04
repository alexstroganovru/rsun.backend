<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Actions\Coupon;

use Shop\Basket\Module\Data\BasketCoupon\UpdateBasketCouponData;
use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Entities\BasketCoupon;

final class UpdateBasketCouponAction extends AbstractBasketCouponAction
{
    public function __construct(
        public Basket $basket,
        public BasketCoupon $basketCoupon,
        public UpdateBasketCouponData $data
    ) {
        parent::__construct($basket);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->coupon()->update($this->basket, $this->basketCoupon, $this->data);
    }
}
