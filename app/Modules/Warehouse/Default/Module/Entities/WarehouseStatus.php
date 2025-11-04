<?php

declare(strict_types=1);

namespace Warehouse\Default\Module\Entities;

use App\Models\AbstractStatusModel;
use Warehouse\Default\Module\Dictionaries\WarehouseDictionary;
use Warehouse\Default\Module\Enums\WarehouseStatusEnum;

/**
 * @mixin IdeHelperWarehouseStatus
 */
class WarehouseStatus extends AbstractStatusModel
{
    protected $table = WarehouseDictionary::TABLE_STATUS;

    protected function casts(): array
    {
        return [WarehouseDictionary::FIELD_STATUS => WarehouseStatusEnum::class];
    }
}
