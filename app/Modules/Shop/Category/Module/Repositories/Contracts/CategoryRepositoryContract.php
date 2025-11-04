<?php

declare(strict_types=1);

namespace Shop\Category\Module\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Shop\Category\Module\Data\Category\ChangeStatusCategoryData;
use Shop\Category\Module\Data\Category\CreateCategoryData;
use Shop\Category\Module\Data\Category\UpdateCategoryData;
use Shop\Category\Module\Entities\Category;

interface CategoryRepositoryContract
{
    public function existsById(string $categoryId): bool;

    public function findById(string $categoryId, string|array $relationship = []): Category;

    /** @return Collection<Category> */
    public function getList(string|array $relationship = []): Collection;

    /** @return LengthAwarePaginator<Category> */
    public function getListWithPagination(string|array $relationship = []): LengthAwarePaginator;

    public function load(Category $category, string|array $relationship = []): Category;

    public function fresh(Category $category): Category;

    public function create(CreateCategoryData $data): Category;

    public function update(Category $category, UpdateCategoryData $data): void;

    public function delete(Category $category): void;

    public function changeStatus(Category $category, ChangeStatusCategoryData $data): void;
}
