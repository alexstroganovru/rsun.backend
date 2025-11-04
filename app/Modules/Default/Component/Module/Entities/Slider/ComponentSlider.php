<?php

declare(strict_types=1);

namespace Default\Component\Module\Entities\Slider;

use App\Dictionaries\ModelDictionary;
use App\Models\Contracts\HasLog;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use Default\Component\Module\Dictionaries\ComponentDictionary;
use Default\Component\Module\Dictionaries\ComponentSliderDictionary;
use Default\Component\Module\Entities\Contracts\Component as ComponentContract;
use Default\Component\Module\Entities\AbstractEntity;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @mixin IdeHelperComponentSlider
 */
class ComponentSlider extends AbstractEntity implements ComponentContract, HasLog
{
    use DeleteAt;
    use HasAlias;

    public const string MORPH_ALIAS = ComponentSliderDictionary::MORPH_ALIAS;

    protected $table = ComponentSliderDictionary::TABLE;

    protected $fillable = [ComponentSliderDictionary::FIELD_TEMPLATE];

    protected $hidden = [
        ComponentSliderDictionary::FIELD_ID,

        ModelDictionary::FIELD_CREATED_AT,
        ModelDictionary::FIELD_UPDATED_AT,
    ];

    protected $with = [ComponentSliderDictionary::RELATIONSHIP_SLIDE_LIST];

    public function logList(): HasMany
    {
        return $this->hasMany(ComponentSliderLog::class, ComponentDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }

    public function slideList(): HasMany
    {
        return $this->hasMany(ComponentSliderSlide::class, ComponentSliderDictionary::FIELD_RELATION_ID)->latest();
    }
}
