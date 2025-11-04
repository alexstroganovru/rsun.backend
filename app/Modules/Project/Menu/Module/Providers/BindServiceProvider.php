<?php

declare(strict_types=1);

namespace Project\Menu\Module\Providers;

use App\Providers\AbstractBindServiceProvider;
use Project\Menu\Module\Repositories\Contracts\ProjectMenuElementRepositoryContract;
use Project\Menu\Module\Repositories\Contracts\ProjectMenuRepositoryContract;
use Project\Menu\Module\Repositories\ProjectMenuElementRepository;
use Project\Menu\Module\Repositories\ProjectMenuRepository;
use Project\Menu\Module\Services\Contracts\ProjectMenuElementServiceContract;
use Project\Menu\Module\Services\Contracts\ProjectMenuServiceContract;
use Project\Menu\Module\Services\ProjectMenuElementService;
use Project\Menu\Module\Services\ProjectMenuService;

final class BindServiceProvider extends AbstractBindServiceProvider
{
    protected function repositories(): void
    {
        $this->app->bind(ProjectMenuElementRepositoryContract::class, ProjectMenuElementRepository::class);
        $this->app->bind(ProjectMenuRepositoryContract::class, ProjectMenuRepository::class);
    }

    protected function services(): void
    {
        $this->app->bind(ProjectMenuElementServiceContract::class, ProjectMenuElementService::class);
        $this->app->bind(ProjectMenuServiceContract::class, ProjectMenuService::class);
    }
}
