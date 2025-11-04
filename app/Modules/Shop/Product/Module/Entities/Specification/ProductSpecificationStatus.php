<?php

declare(strict_types=1);

namespace Shop\Product\Module\Entities\Specification;

use App\Models\AbstractStatusModel;
use Shop\Product\Module\Dictionaries\ProductSpecificationDictionary;
use Shop\Product\Module\Enums\Specification\ProductSpecificationStatusEnum;

/**
 * @mixin IdeHelperProductSpecificationStatus
 */
class ProductSpecificationStatus extends AbstractStatusModel
{
    protected $table = ProductSpecificationDictionary::TABLE_STATUS;

    protected function casts(): array
    {
        return [ProductSpecificationDictionary::FIELD_STATUS => ProductSpecificationStatusEnum::class];
    }
}
