<?php

declare(strict_types=1);

namespace Warehouse\Product\Module\Repositories\Contracts;

use Shop\Product\Module\Repositories\Contracts\ProductRepositoryContract;
use Warehouse\Default\Module\Entities\Warehouse;
use Warehouse\Product\Module\Data\WarehouseProduct\ChangeStatusWarehouseProductData;
use Warehouse\Product\Module\Data\WarehouseProduct\CreateWarehouseProductData;
use Warehouse\Product\Module\Data\WarehouseProduct\UpdateWarehouseProductData;
use Warehouse\Product\Module\Entities\WarehouseProduct;

interface WarehouseProductRepositoryContract
{
    public function realProduct(): ProductRepositoryContract;

    // ---

    public function existsById(Warehouse $warehouse, string $warehouseProductId): bool;

    public function findById(Warehouse $warehouse, string $warehouseProductId): WarehouseProduct;

    public function load(
        Warehouse $warehouse,
        WarehouseProduct $warehouseProduct,
        string|array $relationship = []
    ): WarehouseProduct;

    public function fresh(Warehouse $warehouse, WarehouseProduct $warehouseProduct): WarehouseProduct;

    public function create(Warehouse $warehouse, CreateWarehouseProductData $data): WarehouseProduct;

    public function update(
        Warehouse $warehouse,
        WarehouseProduct $warehouseProduct,
        UpdateWarehouseProductData $data
    ): void;

    public function delete(
        Warehouse $warehouse,
        WarehouseProduct $warehouseProduct
    ): void;

    public function changeStatus(
        Warehouse $warehouse,
        WarehouseProduct $warehouseProduct,
        ChangeStatusWarehouseProductData $data
    ): void;
}
