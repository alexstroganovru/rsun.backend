<?php

declare(strict_types=1);

namespace Warehouse\Product\Module\Actions;

use Warehouse\Default\Module\Entities\Warehouse;
use Warehouse\Product\Module\Data\WarehouseProduct\CreateWarehouseProductData;
use Warehouse\Product\Module\Entities\WarehouseProduct;

final class CreateWarehouseProductAction extends AbstractAction
{
    public function __construct(
        public Warehouse $warehouse,
        public CreateWarehouseProductData $data
    ) {
        parent::__construct($warehouse);
    }

    public function handle(): WarehouseProduct
    {
        return $this->repository->create($this->warehouse, $this->data);
    }
}
