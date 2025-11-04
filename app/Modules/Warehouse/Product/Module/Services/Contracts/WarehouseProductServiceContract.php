<?php

declare(strict_types=1);

namespace Warehouse\Product\Module\Services\Contracts;

use Warehouse\Product\Module\Data\WarehouseProduct\ChangeStatusWarehouseProductData;
use Warehouse\Product\Module\Data\WarehouseProduct\UpdateWarehouseProductData;
use Warehouse\Product\Module\Entities\WarehouseProduct;

interface WarehouseProductServiceContract
{
    public function get(): WarehouseProduct;

    public function set(WarehouseProduct $warehouseProduct): self;

    public function refresh(): self;

    public function update(UpdateWarehouseProductData $data, bool $refresh = false): self;

    public function delete(): void;

    public function changeStatus(ChangeStatusWarehouseProductData $data, bool $refresh = false): self;
}
