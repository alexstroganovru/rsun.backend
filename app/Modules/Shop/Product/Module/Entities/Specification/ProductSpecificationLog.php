<?php

declare(strict_types=1);

namespace Shop\Product\Module\Entities\Specification;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Shop\Product\Module\Dictionaries\ProductSpecificationDictionary;
use Shop\Product\Module\Enums\Specification\ProductSpecificationLogTypeEnum;

/**
 * @mixin IdeHelperProductSpecificationLog
 */
class ProductSpecificationLog extends AbstractLogModel
{
    protected $table = ProductSpecificationDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => ProductSpecificationLogTypeEnum::class];
    }
}
