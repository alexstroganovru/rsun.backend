<?php

declare(strict_types=1);

namespace Shop\Category\Module\Services;

use Shop\Category\Module\Entities\Category;
use Shop\Category\Module\Services\Contracts\CategoryServiceContract;

final class CategoryServiceFactory
{
    private Category $category;

    public function withModel(Category $category): self
    {
        $this->category = $category;

        return $this;
    }

    public function make(): CategoryServiceContract
    {
        return new CategoryService($this->category, CategoryManager::repository());
        /*
        return app()->make(CategoryServiceContract::class, [
            'category' => $this->category,
            'repository' => CategoryManager::repository(),
        ]);
        // FIXME: NOT IDEAS WHY NOT WORKING
        */
    }
}
