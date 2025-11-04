<?php

declare(strict_types=1);

namespace Http\Admin\Module\Repositories\Contracts\Shop;

use Illuminate\Pagination\LengthAwarePaginator;
use Shop\Brand\Module\Entities\Brand;

interface AdminShopBrandHttpRepositoryContract
{
    /** @return LengthAwarePaginator<Brand> */
    public function getListWithPagination(string|array $relationship = []): LengthAwarePaginator;

    public function findById(string $brandId, string|array $relationship = []): ?Brand;
}
