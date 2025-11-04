<?php

declare(strict_types=1);

namespace Project\Menu\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractModel;
use App\Models\Contracts\HasStatus;
use App\Models\Traits\Date\CloseAt;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use App\Models\Traits\HasParent;
use Default\Page\Module\Entities\Page;
use Default\Url\Module\Dictionaries\UrlDictionary;
use Default\Url\Module\Entities\Url;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Project\Menu\Module\Dictionaries\ProjectMenuDictionary;
use Project\Menu\Module\Dictionaries\ProjectMenuElementDictionary;
use Project\Menu\Module\Enums\ProjectMenuElementStatusEnum;
use Project\Menu\Module\Events\ProjectMenuElementCreated;
use Staudenmeir\EloquentHasManyDeep\HasOneDeep;

/**
 * @property Url $url
 * @property string $endpoint
 *
 * @mixin IdeHelperProjectMenuElement
 */
class ProjectMenuElement extends AbstractEntity implements HasStatus
{
    use CloseAt;
    use DeleteAt;
    use HasAlias;
    use HasParent;
    use Traits\ProjectMenuElementCaching;

    public const string MORPH_ALIAS = ProjectMenuElementDictionary::MORPH_ALIAS;

    protected $table = ProjectMenuElementDictionary::TABLE;

    protected $fillable = [
        ModelDictionary::FIELD_PARENT_ID,

        ProjectMenuElementDictionary::FIELD_TITLE,

        ModelDictionary::FIELD_MORPH_ID,
        ModelDictionary::FIELD_MORPH_TYPE,
    ];

    protected $hidden = [
        ProjectMenuElementDictionary::FIELD_ID,

        ProjectMenuDictionary::FIELD_RELATION_ID,

        ModelDictionary::FIELD_MORPH_ID,
        ModelDictionary::FIELD_MORPH_TYPE,

        ModelDictionary::FIELD_PIVOT,
    ];

    protected $dispatchesEvents = [ModelDictionary::EVENT_BASE_CREATED => ProjectMenuElementCreated::class];

    protected $appends = [UrlDictionary::FIELD_APPENDS_ENDPOINT];

    protected $with = [UrlDictionary::RELATIONSHIP_URL];

    public function getProjectMenuId(): string
    {
        return $this->getAttribute(ProjectMenuDictionary::FIELD_RELATION_ID);
    }

    public function endpoint(): Attribute
    {
        return Attribute::make(get: fn (): ?string => $this->url->getPath());
    }

    public function getUrlAttribute(): ?AbstractModel
    {
        $url = $this->generateUrlCache();

        $this->setRelation(UrlDictionary::RELATIONSHIP_URL, $url);

        return $url;
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(ProjectMenu::class, ProjectMenuDictionary::FIELD_RELATION_ID);
    }

    public function statusList(): HasMany
    {
        return $this->hasMany(
            ProjectMenuElementStatus::class,
            ProjectMenuElementDictionary::FIELD_RELATION_ID
        )->latest();
    }

    public function lastStatus(): HasOne
    {
        return $this->statusList()->one();
    }

    public function model(): MorphTo
    {
        return $this->morphTo();
    }

    public function url(): HasOneDeep
    {
        return $this->hasOneDeep(
            Url::class,
            [Page::class],
            [ModelDictionary::FIELD_ID, ModelDictionary::FIELD_MORPH_ID],
            [ModelDictionary::FIELD_MORPH_ID]
        );
    }

    protected function casts(): array
    {
        return [
            ProjectMenuElementDictionary::FIELD_STATUS => ProjectMenuElementStatusEnum::class,

            ...parent::casts(),
        ];
    }
}
