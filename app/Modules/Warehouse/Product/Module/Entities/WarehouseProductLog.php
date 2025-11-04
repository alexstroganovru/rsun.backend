<?php

declare(strict_types=1);

namespace Warehouse\Product\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Warehouse\Product\Module\Dictionaries\WarehouseProductDictionary;
use Warehouse\Product\Module\Enums\WarehouseProductLogTypeEnum;

/**
 * @mixin IdeHelperWarehouseProductLog
 */
class WarehouseProductLog extends AbstractLogModel
{
    protected $table = WarehouseProductDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => WarehouseProductLogTypeEnum::class];
    }
}
