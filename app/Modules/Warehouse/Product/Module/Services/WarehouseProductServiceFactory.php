<?php

declare(strict_types=1);

namespace Warehouse\Product\Module\Services;

use Warehouse\Default\Module\Entities\Warehouse;
use Warehouse\Product\Module\Entities\WarehouseProduct;
use Warehouse\Product\Module\Services\Contracts\WarehouseProductServiceContract;

final class WarehouseProductServiceFactory
{
    private Warehouse $warehouse;

    private WarehouseProduct $warehouseProduct;

    public function withWarehouse(Warehouse $warehouse): self
    {
        $this->warehouse = $warehouse;

        return $this;
    }

    public function withModel(WarehouseProduct $warehouseProduct): self
    {
        $this->warehouseProduct = $warehouseProduct;

        return $this;
    }

    public function make(): WarehouseProductServiceContract
    {
        return new WarehouseProductService($this->warehouse, $this->warehouseProduct, WarehouseProductManager::repository());
        /*
        return app()->make(WarehouseProductServiceContract::class, [
            'warehouse' => $this->warehouse,
            'warehouseProduct' => $this->warehouseProduct,
            'repository' => WarehouseProductManager::repository(),
        ]);
        // FIXME: NOT IDEAS WHY NOT WORKING
        */
    }
}
