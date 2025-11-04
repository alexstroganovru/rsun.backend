<?php

declare(strict_types=1);

namespace Default\Component\Module\Entities\Slider;

use App\Models\AbstractStatusModel;
use Default\Component\Module\Dictionaries\ComponentSliderSlideDictionary;
use Default\Component\Module\Enums\Slider\ComponentSliderSlideStatusEnum;

/**
 * @mixin IdeHelperComponentSliderSlideStatus
 */
class ComponentSliderSlideStatus extends AbstractStatusModel
{
    protected $table = ComponentSliderSlideDictionary::TABLE_STATUS;

    protected function casts(): array
    {
        return [ComponentSliderSlideDictionary::FIELD_STATUS => ComponentSliderSlideStatusEnum::class];
    }
}
