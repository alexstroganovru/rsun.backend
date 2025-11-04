<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Actions\Coupon;

use Shop\Basket\Module\Data\BasketCoupon\ApplyBasketCouponData;
use Shop\Basket\Module\Data\BasketCoupon\CreateBasketCouponData;
use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Entities\BasketCoupon;
use Shop\Basket\Module\Exceptions\Rule\BasketCoupon\BasketCouponAlreadyApplied;
use Shop\Basket\Module\Exceptions\Rule\BasketCoupon\BasketCouponMultiNotAllowed;
use Shop\Coupon\Module\Dictionaries\CouponDictionary;
use Shop\Coupon\Module\Entities\Coupon;
use Shop\Coupon\Module\Enums\CouponTypeEnum;
use Shop\Coupon\Module\Services\CouponManager;

final class ApplyBasketCouponAction extends AbstractBasketCouponAction
{
    private ?Coupon $coupon = null;

    public function __construct(
        public Basket $basket,
        public ApplyBasketCouponData $data
    ) {
        parent::__construct($basket);
    }

    public function handle(): BasketCoupon
    {
        $this->coupon = $this->repository->coupon()->realCoupon()->findById($this->data->couponId);

        $this->validate();

        return $this->createBasketCoupon();
    }

    public function validate(): void
    {
        parent::validate();

        $this->basket->couponList->firstWhere(CouponDictionary::FIELD_RELATION_ID, $this->data->couponId) &&
        throw new BasketCouponAlreadyApplied();

        ((! $this->coupon->is_multi && $this->basket->couponList->isNotEmpty()) ||
            $this->basket->couponList->contains(CouponDictionary::FIELD_IS_MULTI, false)
        ) && throw new BasketCouponMultiNotAllowed();

        // TODO: Implement check basket coupon rules
    }

    private function createBasketCoupon(): BasketCoupon
    {
        $service = CouponManager::service($this->coupon);

        return (new CreateBasketCouponAction($this->basket, CreateBasketCouponData::from([
            'couponId' => $this->coupon->getKey(),
            'title' => $this->coupon->title,
            'appliedValue' => match ($this->coupon->type) {
                CouponTypeEnum::PERCENTAGE => $service->calculateTotalApplied($this->basket->amounts->products),
                default => $service->calculateTotalApplied(),
            },
        ])))->handle();
    }
}
