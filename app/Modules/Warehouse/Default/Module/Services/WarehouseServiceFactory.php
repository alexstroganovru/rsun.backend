<?php

declare(strict_types=1);

namespace Warehouse\Default\Module\Services;

use Warehouse\Default\Module\Entities\Warehouse;
use Warehouse\Default\Module\Services\Contracts\WarehouseServiceContract;

final class WarehouseServiceFactory
{
    private Warehouse $warehouse;

    public function withModel(Warehouse $warehouse): self
    {
        $this->warehouse = $warehouse;

        return $this;
    }

    public function make(): WarehouseServiceContract
    {
        return new WarehouseService($this->warehouse, WarehouseManager::repository());
        /*
        return app()->make(WarehouseServiceContract::class, [
            'warehouse' => $this->warehouse,
            'repository' => WarehouseManager::repository(),
        ]);
        // FIXME: NOT IDEAS WHY NOT WORKING
        */
    }
}
