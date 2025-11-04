<?php

declare(strict_types=1);

namespace Warehouse\Default\Module\Repositories\Contracts;

use Warehouse\Default\Module\Data\Warehouse\ChangeStatusWarehouseData;
use Warehouse\Default\Module\Data\Warehouse\CreateWarehouseData;
use Warehouse\Default\Module\Data\Warehouse\UpdateWarehouseData;
use Warehouse\Default\Module\Entities\Warehouse;

interface WarehouseRepositoryContract
{
    public function existsById(string $warehouseId): bool;

    public function findById(string $warehouseId): Warehouse;

    public function load(Warehouse $warehouse, string|array $relationship = []): Warehouse;

    public function fresh(Warehouse $warehouse): Warehouse;

    public function create(CreateWarehouseData $data): Warehouse;

    public function update(Warehouse $warehouse, UpdateWarehouseData $data): void;

    public function delete(Warehouse $warehouse): void;

    public function changeStatus(Warehouse $warehouse, ChangeStatusWarehouseData $data): void;
}
