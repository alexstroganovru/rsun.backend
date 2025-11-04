<?php

declare(strict_types=1);

namespace Warehouse\Product\Module\Actions;

use Warehouse\Default\Module\Entities\Warehouse;
use Warehouse\Product\Module\Entities\WarehouseProduct;

abstract class AbstractWarehouseProductAction extends AbstractAction
{
    public function __construct(
        public Warehouse $warehouse,
        public WarehouseProduct $warehouseProduct,
    ) {
        parent::__construct($warehouse);
    }

    public function validate(): void {}
}
