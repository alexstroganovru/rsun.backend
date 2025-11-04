<?php

declare(strict_types=1);

namespace Default\Component\Module\Entities\Slider;

use App\Models\Contracts\HasStatus;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use Default\Component\Module\Dictionaries\ComponentSliderDictionary;
use Default\Component\Module\Dictionaries\ComponentSliderSlideDictionary;
use Default\Component\Module\Entities\AbstractEntity;
use Default\Component\Module\Enums\Slider\ComponentSliderSlideStatusEnum;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @mixin IdeHelperComponentSliderSlide
 */
class ComponentSliderSlide extends AbstractEntity implements HasStatus
{
    use DeleteAt;
    use HasAlias;

    public const string MORPH_ALIAS = ComponentSliderSlideDictionary::MORPH_ALIAS;

    protected $table = ComponentSliderSlideDictionary::TABLE;

    protected $fillable = [
        ComponentSliderSlideDictionary::FIELD_TITLE,
        ComponentSliderSlideDictionary::FIELD_TEXT,
        ComponentSliderSlideDictionary::FIELD_LINK,
    ];

    protected $hidden = [
        ComponentSliderDictionary::FIELD_ID,
        ComponentSliderDictionary::FIELD_RELATION_ID,
    ];

    public function statusList(): HasMany
    {
        return $this->hasMany(ComponentSliderSlideStatus::class, ComponentSliderDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastStatus(): HasOne
    {
        return $this->statusList()->one();
    }

    protected function casts(): array
    {
        return [
            ComponentSliderSlideDictionary::FIELD_STATUS => ComponentSliderSlideStatusEnum::class,

            ...parent::casts(),
        ];
    }
}
