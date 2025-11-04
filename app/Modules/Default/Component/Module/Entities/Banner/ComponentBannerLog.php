<?php

declare(strict_types=1);

namespace Default\Component\Module\Entities\Banner;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Default\Component\Module\Dictionaries\ComponentBannerDictionary;
use Default\Component\Module\Enums\Banner\ComponentBannerLogTypeEnum;

/**
 * @mixin IdeHelperComponentBannerLog
 */
class ComponentBannerLog extends AbstractLogModel
{
    protected $table = ComponentBannerDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => ComponentBannerLogTypeEnum::class];
    }
}
