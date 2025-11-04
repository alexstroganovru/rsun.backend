<?php

declare(strict_types=1);

namespace Shop\Coupon\Module\Services\Contracts;

use Shop\Coupon\Module\Data\Coupon\ChangeStatusCouponData;
use Shop\Coupon\Module\Data\Coupon\UpdateCouponData;
use Shop\Coupon\Module\Entities\Coupon;

interface CouponServiceContract
{
    public function get(): Coupon;

    public function set(Coupon $coupon): self;

    public function refresh(): self;

    public function update(UpdateCouponData $data, bool $refresh = false): self;

    public function delete(): void;

    public function changeStatus(ChangeStatusCouponData $data, bool $refresh = false): self;

    public function calculateTotalApplied(mixed ...$args): int;
}
