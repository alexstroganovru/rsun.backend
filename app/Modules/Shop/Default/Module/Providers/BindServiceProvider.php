<?php

declare(strict_types=1);

namespace Shop\Default\Module\Providers;

use App\Providers\AbstractBindServiceProvider;

final class BindServiceProvider extends AbstractBindServiceProvider
{
    protected function repositories(): void
    {
        // $this->app->bind(ShopRepositoryContract::class, ShopRepository::class);
    }

    protected function services(): void
    {
        // $this->app->bind(ShopServiceContract::class, ShopService::class);
    }
}
