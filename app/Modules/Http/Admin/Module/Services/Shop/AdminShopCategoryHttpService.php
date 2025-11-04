<?php

declare(strict_types=1);

namespace Http\Admin\Module\Services\Shop;

use Http\Admin\Module\Repositories\Contracts\Shop\AdminShopCategoryHttpRepositoryContract;
use Http\Admin\Module\Services\AbstractService;
use Http\Admin\Module\Services\Contracts\Shop\AdminShopCategoryHttpServiceContract;
use Shop\Category\Module\Data\Category\UpdateCategoryData;
use Shop\Category\Module\Entities\Category;
use Shop\Category\Module\Services\CategoryManager;
use Shop\Category\Module\Services\Contracts\CategoryServiceContract;

class AdminShopCategoryHttpService extends AbstractService implements AdminShopCategoryHttpServiceContract
{
    private CategoryServiceContract $service;

    public function __construct(
        private readonly Category $category,
        private readonly AdminShopCategoryHttpRepositoryContract $repository
    ) {
        $this->service = CategoryManager::service($this->category);
    }

    public function update(UpdateCategoryData $data): Category
    {
        return $this->service->update($data, refresh: true)->get();
    }

    public function delete(): void
    {
        $this->service->delete();
    }
}
