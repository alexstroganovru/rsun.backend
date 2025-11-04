<?php

declare(strict_types=1);

namespace Project\Default\Module\Entities;

use App\Models\AbstractStatusModel;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Enums\ProjectStatusEnum;

/**
 * @mixin IdeHelperProjectStatus
 */
class ProjectStatus extends AbstractStatusModel
{
    protected $table = ProjectDictionary::TABLE_STATUS;

    protected function casts(): array
    {
        return [ProjectDictionary::FIELD_STATUS => ProjectStatusEnum::class];
    }
}
