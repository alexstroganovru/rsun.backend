<?php

declare(strict_types=1);

namespace Default\Component\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Default\Component\Module\Dictionaries\ComponentGroupDictionary;
use Default\Component\Module\Enums\ComponentGroupLogTypeEnum;

/**
 * @mixin IdeHelperComponentGroupLog
 */
class ComponentGroupLog extends AbstractLogModel
{
    protected $table = ComponentGroupDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => ComponentGroupLogTypeEnum::class];
    }
}
