<?php

declare(strict_types=1);

namespace Shop\Category\Module\Services;

use Shop\Category\Module\Actions\CreateCategoryAction;
use Shop\Category\Module\Data\Category\CreateCategoryData;
use Shop\Category\Module\Entities\Category;
use Shop\Category\Module\Repositories\CategoryRepository;
use Shop\Category\Module\Repositories\Contracts\CategoryRepositoryContract;
use Shop\Category\Module\Services\Contracts\CategoryServiceContract;

final class CategoryManager
{
    public static function byNew(CreateCategoryData $data): CategoryServiceContract
    {
        return self::service((new CreateCategoryAction($data))->handle());
    }

    // ---

    public static function service(Category $category): CategoryServiceContract
    {
        return self::factory()
            ->withModel($category)
            ->make();
    }

    public static function repository(): CategoryRepositoryContract
    {
        return new CategoryRepository();
        // return app()->make(CategoryRepositoryContract::class); // FIXME: NOT IDEAS WHY NOT WORKING
    }

    // ---

    private static function factory(): CategoryServiceFactory
    {
        return new CategoryServiceFactory();
    }
}
