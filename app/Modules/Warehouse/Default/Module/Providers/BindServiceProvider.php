<?php

declare(strict_types=1);

namespace Warehouse\Default\Module\Providers;

use App\Providers\AbstractBindServiceProvider;
use Warehouse\Default\Module\Repositories\Contracts\WarehouseRepositoryContract;
use Warehouse\Default\Module\Repositories\WarehouseRepository;
use Warehouse\Default\Module\Services\Contracts\WarehouseServiceContract;
use Warehouse\Default\Module\Services\WarehouseService;

final class BindServiceProvider extends AbstractBindServiceProvider
{
    protected function repositories(): void
    {
        $this->app->bind(WarehouseRepositoryContract::class, WarehouseRepository::class);
    }

    protected function services(): void
    {
        $this->app->bind(WarehouseServiceContract::class, WarehouseService::class);
    }
}
