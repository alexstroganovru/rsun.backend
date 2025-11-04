<?php

declare(strict_types=1);

namespace Default\Page\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\Contracts\HasLog;
use App\Models\Contracts\HasStatus;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use App\Models\Traits\HasParent;
use Default\Component\Module\Dictionaries\ComponentDictionary;
use Default\Component\Module\Entities\Contracts\Component as ComponentContract;
use Default\Component\Module\Enums\ComponentTypeEnum;
use Default\Page\Database\Factories\PageComponentFactory;
use Default\Page\Module\Dictionaries\PageComponentDictionary;
use Default\Page\Module\Dictionaries\PageDictionary;
use Default\Page\Module\Enums\PageComponentStatusEnum;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @mixin IdeHelperPageComponent
 */
class PageComponent extends AbstractEntity implements HasLog, HasStatus
{
    use DeleteAt;
    use HasAlias;
    use HasFactory;
    use HasParent;
    use Traits\PageComponentCaching;

    public const string MORPH_ALIAS = PageComponentDictionary::MORPH_ALIAS;

    protected $table = PageComponentDictionary::TABLE;

    protected $fillable = [
        PageComponentDictionary::FIELD_PARENT_ID,

        PageComponentDictionary::FIELD_MIRROR_ID,

        ComponentDictionary::FIELD_RELATION_ID,

        PageComponentDictionary::FIELD_TYPE,

        PageComponentDictionary::FIELD_TITLE,
        PageComponentDictionary::FIELD_ANNOTATION,

        PageComponentDictionary::FIELD_STATIC,
        PageComponentDictionary::FIELD_PROTECTED,
    ];

    protected $hidden = [
        PageComponentDictionary::FIELD_ID,
        PageComponentDictionary::FIELD_PARENT_ID,
        PageComponentDictionary::FIELD_MIRROR_ID,

        PageDictionary::FIELD_RELATION_ID,
        ComponentDictionary::FIELD_RELATION_ID,

        ModelDictionary::FIELD_PIVOT,
    ];

    protected $guarded = [
        PageComponentDictionary::FIELD_ID,
        PageComponentDictionary::FIELD_PARENT_ID,
        PageComponentDictionary::FIELD_MIRROR_ID,

        PageComponentDictionary::FIELD_TYPE,

        PageDictionary::FIELD_RELATION_ID,
        ComponentDictionary::FIELD_RELATION_ID,
    ];

    protected $with = [PageComponentDictionary::RELATIONSHIP_DEFAULT];

    protected $appends = [
        PageComponentDictionary::RELATIONSHIP_DEFAULT,

        PageComponentDictionary::FIELD_APPENDS_IS_MIRROR,
        PageComponentDictionary::FIELD_APPENDS_COMPONENT,
    ];

    public function getPageId(): string
    {
        return $this->getAttribute(PageDictionary::FIELD_RELATION_ID);
    }

    public function isMirror(): Attribute
    {
        return Attribute::make(get: fn (): bool => ($this->getAttribute(PageComponentDictionary::FIELD_MIRROR_ID) !== null));
    }

    public function getDefaultAttribute(): ?self
    {
        $default = $this->generateDefaultCache();

        $this->setRelation(PageComponentDictionary::RELATIONSHIP_DEFAULT, $default);

        return $default;
    }

    public function getComponentAttribute(): ?ComponentContract
    {
        return $this->generateComponentCache();
    }

    public function statusList(): HasMany
    {
        return $this->hasMany(PageComponentStatus::class, PageComponentDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastStatus(): HasOne
    {
        return $this->statusList()->one();
    }

    public function logList(): HasMany
    {
        return $this->hasMany(PageComponentLog::class, PageComponentDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }

    public function default(): BelongsTo
    {
        return $this->belongsTo(self::class, PageComponentDictionary::FIELD_MIRROR_ID)->setModel($this);
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class, PageDictionary::FIELD_RELATION_ID);
    }

    protected function casts(): array
    {
        return [
            PageComponentDictionary::FIELD_TYPE => ComponentTypeEnum::class,
            PageComponentDictionary::FIELD_STATIC => 'boolean',
            PageComponentDictionary::FIELD_PROTECTED => 'boolean',

            PageComponentDictionary::FIELD_STATUS => PageComponentStatusEnum::class,

            ...parent::casts(),
        ];
    }

    protected static function newFactory(): PageComponentFactory
    {
        return PageComponentFactory::new();
    }
}
