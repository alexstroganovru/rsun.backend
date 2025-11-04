<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Coupon;

use Shop\Order\Module\Data\OrderCoupon\CancelOrderCouponData;
use Shop\Order\Module\Entities\Order;

final class CancelOrderCouponAction extends AbstractOrderCouponAction
{
    public function __construct(
        public Order $order,
        public CancelOrderCouponData $data
    ) {
        parent::__construct($order);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->coupon()->deleteByCouponId($this->order, $this->data->couponId);
    }
}
