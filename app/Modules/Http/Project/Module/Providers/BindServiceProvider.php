<?php

declare(strict_types=1);

namespace Http\Project\Module\Providers;

use App\Providers\AbstractBindServiceProvider;
use Http\Project\Module\Repositories\Contracts\ProjectByPageHttpRepositoryContract;
use Http\Project\Module\Repositories\Contracts\ProjectByProductHttpRepositoryContract;
use Http\Project\Module\Repositories\Contracts\ProjectHttpRepositoryContract;
use Http\Project\Module\Repositories\ProjectByPageHttpRepository;
use Http\Project\Module\Repositories\ProjectByProductHttpRepository;
use Http\Project\Module\Repositories\ProjectHttpRepository;
use Http\Project\Module\Services\Contracts\ProjectBasketHttpServiceContract;
use Http\Project\Module\Services\Contracts\ProjectHttpServiceContract;
use Http\Project\Module\Services\Contracts\ProjectOrderHttpServiceContract;
use Http\Project\Module\Services\ProjectBasketHttpService;
use Http\Project\Module\Services\ProjectHttpService;
use Http\Project\Module\Services\ProjectOrderHttpService;

final class BindServiceProvider extends AbstractBindServiceProvider
{
    protected function repositories(): void
    {
        $this->app->bind(ProjectByProductHttpRepositoryContract::class, ProjectByProductHttpRepository::class);
        $this->app->bind(ProjectByPageHttpRepositoryContract::class, ProjectByPageHttpRepository::class);
        $this->app->bind(ProjectHttpRepositoryContract::class, ProjectHttpRepository::class);
    }

    protected function services(): void
    {
        $this->app->bind(ProjectOrderHttpServiceContract::class, ProjectOrderHttpService::class);
        $this->app->bind(ProjectBasketHttpServiceContract::class, ProjectBasketHttpService::class);
        $this->app->bind(ProjectHttpServiceContract::class, ProjectHttpService::class);
    }
}
