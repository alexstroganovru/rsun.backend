<?php

declare(strict_types=1);

namespace Shop\Product\Module\Entities\Flag;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Shop\Product\Module\Dictionaries\ProductFlagDictionary;
use Shop\Product\Module\Enums\Flag\ProductFlagLogTypeEnum;

/**
 * @mixin IdeHelperProductFlagLog
 */
class ProductFlagLog extends AbstractLogModel
{
    protected $table = ProductFlagDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => ProductFlagLogTypeEnum::class];
    }
}
