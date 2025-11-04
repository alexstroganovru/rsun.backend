<?php

declare(strict_types=1);

namespace Default\Component\Module\Entities\Category;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Default\Component\Module\Dictionaries\ComponentCategoryDictionary;
use Default\Component\Module\Enums\Category\ComponentCategoryLogTypeEnum;

/**
 * @mixin IdeHelperComponentCategoryLog
 */
class ComponentCategoryLog extends AbstractLogModel
{
    protected $table = ComponentCategoryDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => ComponentCategoryLogTypeEnum::class];
    }
}
