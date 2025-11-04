<?php

declare(strict_types=1);

namespace Shop\Category\Module\Entities;

use App\Models\AbstractStatusModel;
use Shop\Category\Module\Dictionaries\CategoryDictionary;
use Shop\Category\Module\Enums\CategoryStatusEnum;

/**
 * @mixin IdeHelperCategoryStatus
 */
class CategoryStatus extends AbstractStatusModel
{
    protected $table = CategoryDictionary::TABLE_STATUS;

    protected function casts(): array
    {
        return [CategoryDictionary::FIELD_STATUS => CategoryStatusEnum::class];
    }
}
