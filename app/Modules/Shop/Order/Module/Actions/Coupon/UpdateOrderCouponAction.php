<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Coupon;

use Shop\Order\Module\Data\OrderCoupon\UpdateOrderCouponData;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Entities\OrderCoupon;

final class UpdateOrderCouponAction extends AbstractOrderCouponAction
{
    public function __construct(
        public Order $order,
        public OrderCoupon $orderCoupon,
        public UpdateOrderCouponData $data
    ) {
        parent::__construct($order);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->coupon()->update($this->order, $this->orderCoupon, $this->data);
    }
}
