<?php

declare(strict_types=1);

namespace Default\Component\Module\Entities;

use App\Models\AbstractStatusModel;
use Default\Component\Module\Dictionaries\ComponentDictionary;
use Default\Component\Module\Enums\ComponentStatusEnum;

/**
 * @mixin IdeHelperComponentStatus
 */
class ComponentStatus extends AbstractStatusModel
{
    protected $table = ComponentDictionary::TABLE_STATUS;

    protected function casts(): array
    {
        return [ComponentDictionary::FIELD_STATUS => ComponentStatusEnum::class];
    }
}
