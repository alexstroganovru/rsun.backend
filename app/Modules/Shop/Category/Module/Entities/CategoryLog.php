<?php

declare(strict_types=1);

namespace Shop\Category\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Shop\Category\Module\Dictionaries\CategoryDictionary;
use Shop\Category\Module\Enums\CategoryLogTypeEnum;

/**
 * @mixin IdeHelperCategoryLog
 */
class CategoryLog extends AbstractLogModel
{
    protected $table = CategoryDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => CategoryLogTypeEnum::class];
    }
}
