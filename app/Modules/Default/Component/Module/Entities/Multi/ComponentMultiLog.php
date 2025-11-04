<?php

declare(strict_types=1);

namespace Default\Component\Module\Entities\Multi;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Default\Component\Module\Dictionaries\ComponentMultiDictionary;
use Default\Component\Module\Enums\Multi\ComponentMultiLogTypeEnum;

/**
 * @mixin IdeHelperComponentMultiLog
 */
class ComponentMultiLog extends AbstractLogModel
{
    protected $table = ComponentMultiDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => ComponentMultiLogTypeEnum::class];
    }
}
