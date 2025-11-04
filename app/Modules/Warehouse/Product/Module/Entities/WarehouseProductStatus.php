<?php

declare(strict_types=1);

namespace Warehouse\Product\Module\Entities;

use App\Models\AbstractStatusModel;
use Warehouse\Product\Module\Dictionaries\WarehouseProductDictionary;
use Warehouse\Product\Module\Enums\WarehouseProductStatusEnum;

/**
 * @mixin IdeHelperWarehouseProductStatus
 */
class WarehouseProductStatus extends AbstractStatusModel
{
    protected $table = WarehouseProductDictionary::TABLE_STATUS;

    protected function casts(): array
    {
        return [WarehouseProductDictionary::FIELD_STATUS => WarehouseProductStatusEnum::class];
    }
}
