<?php

declare(strict_types=1);

namespace Default\Component\Module\Entities\Subpage;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Default\Component\Module\Dictionaries\ComponentSubpageDictionary;
use Default\Component\Module\Enums\Subpage\ComponentSubpageLogTypeEnum;

/**
 * @mixin IdeHelperComponentSubpageLog
 */
class ComponentSubpageLog extends AbstractLogModel
{
    protected $table = ComponentSubpageDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => ComponentSubpageLogTypeEnum::class];
    }
}
