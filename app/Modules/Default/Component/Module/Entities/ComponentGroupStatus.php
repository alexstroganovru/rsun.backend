<?php

declare(strict_types=1);

namespace Default\Component\Module\Entities;

use App\Models\AbstractStatusModel;
use Default\Component\Module\Dictionaries\ComponentGroupDictionary;
use Default\Component\Module\Enums\ComponentGroupStatusEnum;

/**
 * @mixin IdeHelperComponentGroupStatus
 */
class ComponentGroupStatus extends AbstractStatusModel
{
    protected $table = ComponentGroupDictionary::TABLE_STATUS;

    protected function casts(): array
    {
        return [ComponentGroupDictionary::FIELD_STATUS => ComponentGroupStatusEnum::class];
    }
}
