<?php

declare(strict_types=1);

namespace Shop\Category\Module\Providers;

use App\Providers\AbstractBindServiceProvider;
use Shop\Category\Module\Repositories\CategoryRepository;
use Shop\Category\Module\Repositories\Contracts\CategoryRepositoryContract;
use Shop\Category\Module\Services\CategoryService;
use Shop\Category\Module\Services\Contracts\CategoryServiceContract;

final class BindServiceProvider extends AbstractBindServiceProvider
{
    protected function repositories(): void
    {
        $this->app->bind(CategoryRepositoryContract::class, CategoryRepository::class);
    }

    protected function services(): void
    {
        $this->app->bind(CategoryServiceContract::class, CategoryService::class);
    }
}
