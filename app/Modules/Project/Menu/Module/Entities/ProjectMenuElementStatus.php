<?php

declare(strict_types=1);

namespace Project\Menu\Module\Entities;

use App\Models\AbstractStatusModel;
use Project\Menu\Module\Dictionaries\ProjectMenuElementDictionary;
use Project\Menu\Module\Enums\ProjectMenuElementStatusEnum;

/**
 * @mixin IdeHelperProjectMenuElementStatus
 */
class ProjectMenuElementStatus extends AbstractStatusModel
{
    protected $table = ProjectMenuElementDictionary::TABLE_STATUS;

    protected function casts(): array
    {
        return [ProjectMenuElementDictionary::FIELD_STATUS => ProjectMenuElementStatusEnum::class];
    }
}
