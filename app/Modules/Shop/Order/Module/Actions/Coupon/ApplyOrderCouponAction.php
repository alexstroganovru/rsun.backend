<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Coupon;

use Shop\Coupon\Module\Dictionaries\CouponDictionary;
use Shop\Coupon\Module\Entities\Coupon;
use Shop\Coupon\Module\Enums\CouponTypeEnum;
use Shop\Coupon\Module\Services\CouponManager;
use Shop\Order\Module\Data\OrderCoupon\ApplyOrderCouponData;
use Shop\Order\Module\Data\OrderCoupon\CreateOrderCouponData;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Entities\OrderCoupon;
use Shop\Order\Module\Exceptions\Rule\OrderCoupon\OrderCouponAlreadyApplied;
use Shop\Order\Module\Exceptions\Rule\OrderCoupon\OrderCouponMultiNotAllowed;

final class ApplyOrderCouponAction extends AbstractOrderCouponAction
{
    private ?Coupon $coupon = null;

    public function __construct(
        public Order $order,
        public ApplyOrderCouponData $data
    ) {
        parent::__construct($order);
    }

    public function handle(): OrderCoupon
    {
        $this->coupon = $this->repository->coupon()->realCoupon()->findById($this->data->couponId);

        $this->validate();

        return $this->createOrderCoupon();
    }

    public function validate(): void
    {
        parent::validate();

        $this->order->couponList->firstWhere(CouponDictionary::FIELD_RELATION_ID, $this->coupon->getKey()) &&
        throw new OrderCouponAlreadyApplied();

        ((! $this->coupon->is_multi && $this->order->couponList->isNotEmpty()) ||
            $this->order->couponList->contains(CouponDictionary::FIELD_IS_MULTI, false)
        ) && throw new OrderCouponMultiNotAllowed();

        // TODO: Implement check basket coupon rules
    }

    private function createOrderCoupon(): OrderCoupon
    {
        $service = CouponManager::service($this->coupon);

        return (new CreateOrderCouponAction($this->order, CreateOrderCouponData::from([
            'couponId' => $this->coupon->getKey(),
            'title' => $this->coupon->title,
            'appliedValue' => match ($this->coupon->type) {
                CouponTypeEnum::PERCENTAGE => $service->calculateTotalApplied($this->order->amounts->products),
                default => $service->calculateTotalApplied(),
            },
        ])))->handle();
    }
}
