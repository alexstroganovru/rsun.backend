<?php

declare(strict_types=1);

namespace Default\Component\Module\Entities\Text;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Default\Component\Module\Dictionaries\ComponentTextDictionary;
use Default\Component\Module\Enums\Text\ComponentTextLogTypeEnum;

/**
 * @mixin IdeHelperComponentTextLog
 */
class ComponentTextLog extends AbstractLogModel
{
    protected $table = ComponentTextDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => ComponentTextLogTypeEnum::class];
    }
}
