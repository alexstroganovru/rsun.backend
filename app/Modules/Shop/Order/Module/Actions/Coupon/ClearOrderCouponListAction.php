<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Coupon;

use Shop\Order\Module\Exceptions\Entity\Order\OrderIsEmpty;

final class ClearOrderCouponListAction extends AbstractOrderCouponAction
{
    public function handle(): void
    {
        try {
            $this->validate();
        } catch (OrderIsEmpty) {
            // ---
        }

        $this->repository->coupon()->deleteAll($this->order);
    }
}
