<?php

declare(strict_types=1);

namespace Project\Product\Module\Providers;

use App\Providers\AbstractBindServiceProvider;
use Project\Product\Module\Repositories\Contracts\ProjectProductRepositoryContract;
use Project\Product\Module\Repositories\ProjectProductRepository;
use Project\Product\Module\Services\Contracts\ProjectProductServiceContract;
use Project\Product\Module\Services\ProjectProductService;

final class BindServiceProvider extends AbstractBindServiceProvider
{
    protected function repositories(): void
    {
        $this->app->bind(ProjectProductRepositoryContract::class, ProjectProductRepository::class);
    }

    protected function services(): void
    {
        $this->app->bind(ProjectProductServiceContract::class, ProjectProductService::class);
    }
}
