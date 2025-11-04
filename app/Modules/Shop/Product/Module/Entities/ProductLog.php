<?php

declare(strict_types=1);

namespace Shop\Product\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Enums\ProductLogTypeEnum;

/**
 * @mixin IdeHelperProductLog
 */
class ProductLog extends AbstractLogModel
{
    protected $table = ProductDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => ProductLogTypeEnum::class];
    }
}
