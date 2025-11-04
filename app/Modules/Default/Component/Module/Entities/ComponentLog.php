<?php

declare(strict_types=1);

namespace Default\Component\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Default\Component\Module\Dictionaries\ComponentDictionary;
use Default\Component\Module\Enums\ComponentLogTypeEnum;

/**
 * @mixin IdeHelperComponentLog
 */
class ComponentLog extends AbstractLogModel
{
    protected $table = ComponentDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => ComponentLogTypeEnum::class];
    }
}
