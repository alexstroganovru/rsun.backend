<?php

declare(strict_types=1);

namespace Project\Default\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Enums\ProjectLogTypeEnum;

/**
 * @mixin IdeHelperProjectLog
 */
class ProjectLog extends AbstractLogModel
{
    protected $table = ProjectDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => ProjectLogTypeEnum::class];
    }
}
