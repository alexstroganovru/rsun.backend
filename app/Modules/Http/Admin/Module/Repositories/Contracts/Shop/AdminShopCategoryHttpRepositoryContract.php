<?php

declare(strict_types=1);

namespace Http\Admin\Module\Repositories\Contracts\Shop;

use Illuminate\Pagination\LengthAwarePaginator;
use Shop\Category\Module\Entities\Category;

interface AdminShopCategoryHttpRepositoryContract
{
    /** @return LengthAwarePaginator<Category> */
    public function getListWithPagination(string|array $relationship = []): LengthAwarePaginator;

    public function findById(string $categoryId, string|array $relationship = []): Category;
}
