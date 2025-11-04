<?php

declare(strict_types=1);

namespace Default\Component\Module\Entities\Banner;

use App\Models\AbstractStatusModel;
use Default\Component\Module\Dictionaries\ComponentBannerElementDictionary;
use Default\Component\Module\Enums\Banner\ComponentBannerElementStatusEnum;

/**
 * @mixin IdeHelperComponentBannerElementStatus
 */
class ComponentBannerElementStatus extends AbstractStatusModel
{
    protected $table = ComponentBannerElementDictionary::TABLE_STATUS;

    protected function casts(): array
    {
        return [ComponentBannerElementDictionary::FIELD_STATUS => ComponentBannerElementStatusEnum::class];
    }
}
