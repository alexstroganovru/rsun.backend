<?php

declare(strict_types=1);

namespace Warehouse\Product\Module\Providers;

use App\Providers\AbstractBindServiceProvider;
use Warehouse\Product\Module\Repositories\Contracts\WarehouseProductRepositoryContract;
use Warehouse\Product\Module\Repositories\WarehouseProductRepository;
use Warehouse\Product\Module\Services\Contracts\WarehouseProductServiceContract;
use Warehouse\Product\Module\Services\WarehouseProductService;

final class BindServiceProvider extends AbstractBindServiceProvider
{
    protected function repositories(): void
    {
        $this->app->bind(WarehouseProductRepositoryContract::class, WarehouseProductRepository::class);
    }

    protected function services(): void
    {
        $this->app->bind(WarehouseProductServiceContract::class, WarehouseProductService::class);
    }
}
