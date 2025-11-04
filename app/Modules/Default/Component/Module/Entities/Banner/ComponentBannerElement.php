<?php

declare(strict_types=1);

namespace Default\Component\Module\Entities\Banner;

use App\Models\Contracts\HasStatus;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use Default\Component\Module\Dictionaries\ComponentBannerDictionary;
use Default\Component\Module\Dictionaries\ComponentBannerElementDictionary;
use Default\Component\Module\Dictionaries\ComponentDictionary;
use Default\Component\Module\Entities\AbstractEntity;
use Default\Component\Module\Enums\Banner\ComponentBannerElementStatusEnum;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @mixin IdeHelperComponentBannerElement
 */
class ComponentBannerElement extends AbstractEntity implements HasStatus
{
    use DeleteAt;
    use HasAlias;

    public const string MORPH_ALIAS = ComponentBannerElementDictionary::MORPH_ALIAS;

    protected $table = ComponentBannerElementDictionary::TABLE;

    protected $fillable = [
        ComponentBannerElementDictionary::FIELD_TITLE,
        ComponentBannerElementDictionary::FIELD_LINK,
    ];

    protected $hidden = [
        ComponentBannerElementDictionary::FIELD_ID,
        ComponentDictionary::FIELD_RELATION_ID,
    ];

    public function statusList(): HasMany
    {
        return $this->hasMany(ComponentBannerElementStatus::class, ComponentBannerDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastStatus(): HasOne
    {
        return $this->statusList()->one();
    }

    protected function casts(): array
    {
        return [
            ComponentBannerElementDictionary::FIELD_STATUS => ComponentBannerElementStatusEnum::class,

            ...parent::casts(),
        ];
    }
}
