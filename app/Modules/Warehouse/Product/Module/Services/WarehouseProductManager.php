<?php

declare(strict_types=1);

namespace Warehouse\Product\Module\Services;

use Shop\Product\Module\Services\ProductManager;
use Warehouse\Default\Module\Entities\Warehouse;
use Warehouse\Product\Module\Actions\CreateWarehouseProductAction;
use Warehouse\Product\Module\Data\WarehouseProduct\CreateWarehouseProductData;
use Warehouse\Product\Module\Entities\WarehouseProduct;
use Warehouse\Product\Module\Repositories\Contracts\WarehouseProductRepositoryContract;
use Warehouse\Product\Module\Repositories\WarehouseProductRepository;
use Warehouse\Product\Module\Services\Contracts\WarehouseProductServiceContract;

final class WarehouseProductManager
{
    public static function byNew(Warehouse $warehouse, CreateWarehouseProductData $data): WarehouseProductServiceContract
    {
        return self::service($warehouse, (new CreateWarehouseProductAction($warehouse, $data))->handle());
    }

    // ---

    public static function service(Warehouse $warehouse, WarehouseProduct $warehouseProduct): WarehouseProductServiceContract
    {
        return self::factory()
            ->withWarehouse($warehouse)
            ->withModel($warehouseProduct)
            ->make();
    }

    public static function repository(): WarehouseProductRepositoryContract
    {
        return new WarehouseProductRepository(
            realProduct: ProductManager::repository(),
        );
        // return app()->make(WarehouseProductRepositoryContract::class); // FIXME: NOT IDEAS WHY NOT WORKING
    }

    // ---

    private static function factory(): WarehouseProductServiceFactory
    {
        return new WarehouseProductServiceFactory();
    }
}
