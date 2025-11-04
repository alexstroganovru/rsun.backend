<?php

declare(strict_types=1);

namespace Http\Admin\Module\Services\Contracts\Shop;

use Shop\Coupon\Module\Data\Coupon\UpdateCouponData;
use Shop\Coupon\Module\Entities\Coupon;

interface AdminShopCouponHttpServiceContract
{
    public function update(UpdateCouponData $data): Coupon;

    public function delete(): void;
}
