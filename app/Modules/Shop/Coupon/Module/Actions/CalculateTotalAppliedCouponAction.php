<?php

declare(strict_types=1);

namespace Shop\Coupon\Module\Actions;

use Shop\Coupon\Module\Enums\CouponTypeEnum;
use Shop\Coupon\Module\Exceptions\Rule\Coupon\CouponExpired;
use Shop\Coupon\Module\Exceptions\Rule\Coupon\CouponLimitHasEnded;
use Shop\Coupon\Module\Exceptions\Rule\Coupon\CouponNotStarted;

final class CalculateTotalAppliedCouponAction extends AbstractCouponAction
{
    public function handle(): int
    {
        $this->validate();

        return match ($this->coupon->type) {
            CouponTypeEnum::FIXED_AMOUNT => $this->fixedAmount(),
            CouponTypeEnum::PERCENTAGE => $this->percentage((int) func_get_arg(0)[0]),
        };
    }

    public function validate(): void
    {
        $this->coupon->limit === 0 && throw new CouponLimitHasEnded();

        $this->coupon->is_not_started && throw new CouponNotStarted();

        $this->coupon->is_expired && throw new CouponExpired();
    }

    private function fixedAmount(): int
    {
        return $this->coupon->value;
    }

    private function percentage(int $amount): int
    {
        return (int) (round($amount * ($this->coupon->value / 100)));
    }
}
