<?php

declare(strict_types=1);

namespace Shop\Coupon\Module\Actions;

use Shop\Coupon\Module\Data\Coupon\UpdateCouponData;
use Shop\Coupon\Module\Entities\Coupon;

final class UpdateCouponAction extends AbstractCouponAction
{
    public function __construct(
        public Coupon $coupon,
        public UpdateCouponData $data
    ) {
        parent::__construct($coupon);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->update($this->coupon, $this->data);
    }
}
