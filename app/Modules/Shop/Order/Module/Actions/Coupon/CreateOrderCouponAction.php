<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Coupon;

use Shop\Coupon\Module\Dictionaries\CouponDictionary;
use Shop\Order\Module\Data\OrderCoupon\CreateOrderCouponData;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Entities\OrderCoupon;
use Shop\Order\Module\Exceptions\Rule\OrderCoupon\OrderCouponAlreadyApplied;

final class CreateOrderCouponAction extends AbstractOrderCouponAction
{
    public function __construct(
        public Order $order,
        public CreateOrderCouponData $data
    ) {
        parent::__construct($order);
    }

    public function handle(): OrderCoupon
    {
        $this->validate();

        return $this->repository->coupon()->create($this->order, $this->data);
    }

    public function validate(): void
    {
        parent::validate();

        $this->order->couponList->firstWhere(CouponDictionary::FIELD_RELATION_ID, $this->data->couponId) &&
        throw new OrderCouponAlreadyApplied();
    }
}
