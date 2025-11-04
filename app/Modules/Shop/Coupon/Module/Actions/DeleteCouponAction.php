<?php

declare(strict_types=1);

namespace Shop\Coupon\Module\Actions;

final class DeleteCouponAction extends AbstractCouponAction
{
    public function handle(): void
    {
        $this->validate();

        $this->repository->delete($this->coupon);
    }
}
