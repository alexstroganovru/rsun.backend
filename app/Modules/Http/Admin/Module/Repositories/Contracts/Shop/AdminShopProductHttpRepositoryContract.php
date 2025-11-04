<?php

declare(strict_types=1);

namespace Http\Admin\Module\Repositories\Contracts\Shop;

use Illuminate\Pagination\LengthAwarePaginator;
use Shop\Product\Module\Entities\Product;

interface AdminShopProductHttpRepositoryContract
{
    /** @return LengthAwarePaginator<Product> */
    public function getListWithPagination(string|array $relationship = []): LengthAwarePaginator;

    public function findById(string $productId, string|array $relationship = []): Product;
}
