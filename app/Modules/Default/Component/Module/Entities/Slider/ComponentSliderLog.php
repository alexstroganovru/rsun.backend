<?php

declare(strict_types=1);

namespace Default\Component\Module\Entities\Slider;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Default\Component\Module\Dictionaries\ComponentSliderDictionary;
use Default\Component\Module\Enums\Slider\ComponentSliderLogTypeEnum;

/**
 * @mixin IdeHelperComponentSliderLog
 */
class ComponentSliderLog extends AbstractLogModel
{
    protected $table = ComponentSliderDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => ComponentSliderLogTypeEnum::class];
    }
}
