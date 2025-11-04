<?php

declare(strict_types=1);

namespace Warehouse\Default\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Warehouse\Default\Module\Dictionaries\WarehouseDictionary;
use Warehouse\Default\Module\Enums\WarehouseLogTypeEnum;

/**
 * @mixin IdeHelperWarehouseLog
 */
class WarehouseLog extends AbstractLogModel
{
    protected $table = WarehouseDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => WarehouseLogTypeEnum::class];
    }
}
