<?php

declare(strict_types=1);

namespace Warehouse\Product\Module\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Warehouse\Product\Module\Dictionaries\WarehouseProductDictionary;
use Warehouse\Product\Module\Entities\WarehouseProduct;
use Warehouse\Product\Module\Enums\WarehouseProductStatusEnum;

final class WarehouseProductCreated
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(WarehouseProduct $warehouseProduct)
    {
        $warehouseProduct->statusList()->create([WarehouseProductDictionary::FIELD_STATUS => WarehouseProductStatusEnum::default()]);
    }
}
