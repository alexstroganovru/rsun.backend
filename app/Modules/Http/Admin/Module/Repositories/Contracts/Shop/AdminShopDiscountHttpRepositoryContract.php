<?php

declare(strict_types=1);

namespace Http\Admin\Module\Repositories\Contracts\Shop;

use Illuminate\Pagination\LengthAwarePaginator;
use Shop\Discount\Module\Entities\Discount;

interface AdminShopDiscountHttpRepositoryContract
{
    /** @return LengthAwarePaginator<Discount> */
    public function getListWithPagination(string|array $relationship = []): LengthAwarePaginator;

    public function findById(string $discountId, string|array $relationship = []): Discount;
}
