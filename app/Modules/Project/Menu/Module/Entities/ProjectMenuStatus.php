<?php

declare(strict_types=1);

namespace Project\Menu\Module\Entities;

use App\Models\AbstractStatusModel;
use Project\Menu\Module\Dictionaries\ProjectMenuDictionary;
use Project\Menu\Module\Enums\ProjectMenuStatusEnum;

/**
 * @mixin IdeHelperProjectMenuStatus
 */
class ProjectMenuStatus extends AbstractStatusModel
{
    protected $table = ProjectMenuDictionary::TABLE_STATUS;

    protected function casts(): array
    {
        return [ProjectMenuDictionary::FIELD_STATUS => ProjectMenuStatusEnum::class];
    }
}
