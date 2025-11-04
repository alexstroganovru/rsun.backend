<?php

declare(strict_types=1);

namespace Shop\Discount\Module\Actions;

use Shop\Discount\Module\Enums\DiscountTypeEnum;
use Shop\Discount\Module\Exceptions\Rule\Discount\DiscountExpired;
use Shop\Discount\Module\Exceptions\Rule\Discount\DiscountLimitHasEnded;
use Shop\Discount\Module\Exceptions\Rule\Discount\DiscountNotStarted;

final class CalculateTotalAppliedDiscountAction extends AbstractDiscountAction
{
    public function handle(): int
    {
        $this->validate();

        return match ($this->discount->type) {
            DiscountTypeEnum::FIXED_AMOUNT => $this->fixedAmount(),
            DiscountTypeEnum::PERCENTAGE => $this->percentage((int) func_get_arg(0)[0]),
        };
    }

    public function validate(): void
    {
        $this->discount->limit === 0 && throw new DiscountLimitHasEnded();

        $this->discount->is_not_started && throw new DiscountNotStarted();

        $this->discount->is_expired && throw new DiscountExpired();
    }

    private function fixedAmount(): int
    {
        return $this->discount->value;
    }

    private function percentage(int $sum): int
    {
        return (int) (round($sum * ($this->discount->value / 100)));
    }
}
