<?php

declare(strict_types=1);

namespace Warehouse\Product\Module\Actions;

use Warehouse\Default\Module\Entities\Warehouse;
use Warehouse\Product\Module\Data\WarehouseProduct\UpdateWarehouseProductData;
use Warehouse\Product\Module\Entities\WarehouseProduct;

final class UpdateWarehouseProductAction extends AbstractWarehouseProductAction
{
    public function __construct(
        public Warehouse $warehouse,
        public WarehouseProduct $warehouseProduct,
        public UpdateWarehouseProductData $data
    ) {
        parent::__construct($warehouse, $warehouseProduct);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->update($this->warehouse, $this->warehouseProduct, $this->data);
    }
}
