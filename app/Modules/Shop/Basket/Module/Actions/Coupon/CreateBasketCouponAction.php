<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Actions\Coupon;

use Shop\Basket\Module\Data\BasketCoupon\CreateBasketCouponData;
use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Entities\BasketCoupon;
use Shop\Basket\Module\Exceptions\Rule\BasketCoupon\BasketCouponAlreadyApplied;
use Shop\Coupon\Module\Dictionaries\CouponDictionary;

final class CreateBasketCouponAction extends AbstractBasketCouponAction
{
    public function __construct(
        public Basket $basket,
        public CreateBasketCouponData $data
    ) {
        parent::__construct($basket);
    }

    public function handle(): BasketCoupon
    {
        $this->validate();

        return $this->repository->coupon()->create($this->basket, $this->data);
    }

    public function validate(): void
    {
        parent::validate();

        $this->basket->couponList->firstWhere(CouponDictionary::FIELD_RELATION_ID, $this->data->couponId) &&
        throw new BasketCouponAlreadyApplied();
    }
}
