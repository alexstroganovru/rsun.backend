<?php

declare(strict_types=1);

namespace Project\Default\Module\Providers;

use App\Providers\AbstractBindServiceProvider;
use Project\Default\Module\Repositories\Config\ProjectUrlRepository;
use Project\Default\Module\Repositories\Contracts\Config\ProjectUrlRepositoryContract;
use Project\Default\Module\Repositories\Contracts\ProjectBasketRepositoryContract;
use Project\Default\Module\Repositories\Contracts\ProjectOrderRepositoryContract;
use Project\Default\Module\Repositories\Contracts\ProjectPageRepositoryContract;
use Project\Default\Module\Repositories\Contracts\ProjectRepositoryContract;
use Project\Default\Module\Repositories\ProjectBasketRepository;
use Project\Default\Module\Repositories\ProjectOrderRepository;
use Project\Default\Module\Repositories\ProjectPageRepository;
use Project\Default\Module\Repositories\ProjectRepository;
use Project\Default\Module\Services\Contracts\ProjectBasketServiceContract;
use Project\Default\Module\Services\Contracts\ProjectOrderServiceContract;
use Project\Default\Module\Services\Contracts\ProjectPageServiceContract;
use Project\Default\Module\Services\Contracts\ProjectServiceContract;
use Project\Default\Module\Services\ProjectBasketService;
use Project\Default\Module\Services\ProjectOrderService;
use Project\Default\Module\Services\ProjectPageService;
use Project\Default\Module\Services\ProjectService;

final class BindServiceProvider extends AbstractBindServiceProvider
{
    protected function repositories(): void
    {
        $this->app->bind(ProjectUrlRepositoryContract::class, ProjectUrlRepository::class);

        $this->app->bind(ProjectOrderRepositoryContract::class, ProjectOrderRepository::class);

        $this->app->bind(ProjectBasketRepositoryContract::class, ProjectBasketRepository::class);

        $this->app->bind(ProjectPageRepositoryContract::class, ProjectPageRepository::class);
        $this->app->bind(ProjectRepositoryContract::class, ProjectRepository::class);
    }

    protected function services(): void
    {
        $this->app->bind(ProjectOrderServiceContract::class, ProjectOrderService::class);
        $this->app->bind(ProjectBasketServiceContract::class, ProjectBasketService::class);
        $this->app->bind(ProjectPageServiceContract::class, ProjectPageService::class);
        $this->app->bind(ProjectServiceContract::class, ProjectService::class);
    }
}
