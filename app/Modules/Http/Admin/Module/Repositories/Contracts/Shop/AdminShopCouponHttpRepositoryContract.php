<?php

declare(strict_types=1);

namespace Http\Admin\Module\Repositories\Contracts\Shop;

use Illuminate\Pagination\LengthAwarePaginator;
use Shop\Coupon\Module\Entities\Coupon;

interface AdminShopCouponHttpRepositoryContract
{
    /** @return LengthAwarePaginator<Coupon> */
    public function getListWithPagination(string|array $relationship = []): LengthAwarePaginator;

    public function findById(string $couponId, string|array $relationship = []): Coupon;
}
