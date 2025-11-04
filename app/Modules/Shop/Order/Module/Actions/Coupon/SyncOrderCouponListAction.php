<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Coupon;

use Shop\Order\Module\Entities\OrderCoupon;
use Shop\Order\Module\Exceptions\Entity\Order\OrderIsEmpty;
use Shop\Order\Module\Exceptions\Rule\OrderCoupon\OrderCouponDisableChange;

final class SyncOrderCouponListAction extends AbstractOrderCouponAction
{
    private bool $change = false;

    public function handle(): bool
    {
        if ($this->order->couponList->isEmpty()) {
            return $this->change;
        }

        try {
            $this->processCouponList();
        } catch (OrderIsEmpty) {
            $this->clearCouponList();
        } catch (OrderCouponDisableChange) {
            // ---
        }

        return $this->change;
    }

    private function clearCouponList(): void
    {
        (new ClearOrderCouponListAction($this->order))->handle();

        $this->change = true;
    }

    private function processCouponList(): void
    {
        $this->change = $this->order->couponList->filter(
            fn (OrderCoupon $orderCoupon) => (new SyncOrderCouponAction($this->order, $orderCoupon))->handle()
        )->isNotEmpty();
    }
}
