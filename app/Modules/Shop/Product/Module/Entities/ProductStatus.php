<?php

declare(strict_types=1);

namespace Shop\Product\Module\Entities;

use App\Models\AbstractStatusModel;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Enums\ProductStatusEnum;

/**
 * @mixin IdeHelperProductStatus
 */
class ProductStatus extends AbstractStatusModel
{
    protected $table = ProductDictionary::TABLE_STATUS;

    protected function casts(): array
    {
        return [ProductDictionary::FIELD_STATUS => ProductStatusEnum::class];
    }
}
