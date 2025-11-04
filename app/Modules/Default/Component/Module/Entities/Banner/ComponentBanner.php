<?php

declare(strict_types=1);

namespace Default\Component\Module\Entities\Banner;

use App\Dictionaries\ModelDictionary;
use App\Models\Contracts\HasLog;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use Default\Component\Module\Dictionaries\ComponentBannerDictionary;
use Default\Component\Module\Dictionaries\ComponentDictionary;
use Default\Component\Module\Entities\Contracts\Component as ComponentContract;
use Default\Component\Module\Entities\AbstractEntity;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @mixin IdeHelperComponentBanner
 */
class ComponentBanner extends AbstractEntity implements ComponentContract, HasLog
{
    use DeleteAt;
    use HasAlias;

    public const string MORPH_ALIAS = ComponentBannerDictionary::MORPH_ALIAS;

    protected $table = ComponentBannerDictionary::TABLE;

    protected $fillable = [ComponentBannerDictionary::FIELD_TEMPLATE];

    protected $hidden = [
        ComponentBannerDictionary::FIELD_ID,

        ModelDictionary::FIELD_CREATED_AT,
        ModelDictionary::FIELD_UPDATED_AT,
    ];

    protected $with = [ComponentBannerDictionary::RELATIONSHIP_BANNER_LIST];

    public function logList(): HasMany
    {
        return $this->hasMany(ComponentBannerLog::class, ComponentDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }

    public function bannerList(): HasMany
    {
        return $this->hasMany(ComponentBannerElement::class, ComponentBannerDictionary::FIELD_RELATION_ID)->latest();
    }
}
