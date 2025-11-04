<?php

declare(strict_types=1);

namespace Warehouse\Product\Module\Actions;

final class DeleteWarehouseProductAction extends AbstractWarehouseProductAction
{
    public function handle(): void
    {
        $this->validate();

        $this->repository->delete($this->warehouse, $this->warehouseProduct);
    }
}
