<?php

declare(strict_types=1);

namespace Default\Component\Module\Providers;

use App\Providers\AbstractBindServiceProvider;

final class BindServiceProvider extends AbstractBindServiceProvider
{
    protected function repositories(): void
    {
        // $this->app->bind(ComponentGroupRepositoryContract::class, ComponentGroupRepository::class);
        // $this->app->bind(ComponentRepositoryContract::class, ComponentRepository::class);
    }

    protected function services(): void
    {
        // $this->app->bind(ComponentGroupServiceContract::class, ComponentGroupService::class);
        // $this->app->bind(ComponentServiceContract::class, ComponentService::class);
    }
}
