<?php

declare(strict_types=1);

namespace Project\Menu\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Project\Menu\Module\Dictionaries\ProjectMenuDictionary;
use Project\Menu\Module\Enums\ProjectMenuLogTypeEnum;

/**
 * @mixin IdeHelperProjectMenuLog
 */
class ProjectMenuLog extends AbstractLogModel
{
    protected $table = ProjectMenuDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => ProjectMenuLogTypeEnum::class];
    }
}
