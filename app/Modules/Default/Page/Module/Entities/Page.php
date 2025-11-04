<?php

declare(strict_types=1);

namespace Default\Page\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\Contracts\HasLog;
use App\Models\Contracts\HasStatus;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use App\Models\Traits\HasParent;
use Default\Page\Database\Factories\PageFactory;
use Default\Page\Module\Dictionaries\PageDictionary;
use Default\Page\Module\Enums\PageStatusEnum;
use Default\Page\Module\Events\PageCreated;
use Default\Seo\Module\Entities\Contracts\HasBreadcrumbs;
use Default\Seo\Module\Entities\Contracts\HasSeo;
use Default\Seo\Module\Entities\Traits\HasBreadcrumbs as HasBreadcrumbsTrait;
use Default\Seo\Module\Entities\Traits\HasSeo as HasSeoTrait;
use Default\Url\Module\Entities\Contracts\HasUrl;
use Default\Url\Module\Entities\Traits\HasUrl as HasUrlTrait;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Project\Default\Module\Dictionaries\ProjectDictionary;

/**
 * @mixin IdeHelperPage
 */
class Page extends AbstractEntity implements HasBreadcrumbs, HasLog, HasSeo, HasStatus, HasUrl
{
    use DeleteAt;
    use HasAlias;
    use HasBreadcrumbsTrait;
    use HasFactory;
    use HasParent;
    use HasSeoTrait;
    use HasUrlTrait;

    public const string MORPH_ALIAS = PageDictionary::MORPH_ALIAS;

    public const string FIELD_RELATION_ID = PageDictionary::FIELD_RELATION_ID; // FIXME:DELETE Удалить если не используется

    protected $table = PageDictionary::TABLE;

    protected $fillable = [
        PageDictionary::FIELD_PARENT_ID,

        PageDictionary::FIELD_TITLE,
        PageDictionary::FIELD_ANNOTATION,
    ];

    protected $hidden = [
        PageDictionary::FIELD_ID,
        ProjectDictionary::FIELD_RELATION_ID,

        ModelDictionary::FIELD_PIVOT,
    ];

    protected $dispatchesEvents = [ModelDictionary::EVENT_BASE_CREATED => PageCreated::class];

    public function getProjectId(): ?string
    {
        return $this->getAttribute(ProjectDictionary::FIELD_RELATION_ID);
    }

    public function isBlank(): Attribute
    {
        return Attribute::make(
            get: fn (): bool => str_ends_with($this->endpoint, PageDictionary::STOP_EXTENSION)
        )->shouldCache();
    }

    public function hasChildren(): Attribute
    {
        return Attribute::make(
            get: fn (): bool => $this->relationLoaded(ModelDictionary::FIELD_CHILDREN) && $this->children->isNotEmpty()
        )->shouldCache();
    }

    public function statusList(): HasMany
    {
        return $this->hasMany(PageStatus::class, PageDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastStatus(): HasOne
    {
        return $this->statusList()->one();
    }

    public function logList(): HasMany
    {
        return $this->hasMany(PageLog::class, PageDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }

    public function componentList(): HasMany
    {
        return $this->hasMany(PageComponent::class, PageDictionary::FIELD_RELATION_ID)->defaultOrder();
    }

    public function component(): HasOne
    {
        return $this->componentList()->one();
    }

    /*
    public function typeAdmin(): Attribute
    {
        return Attribute::make(get: function (): AdminPageTypeEnum {
            $type = ! $this->is_blank ? AdminPageTypeEnum::PAGE : AdminPageTypeEnum::BLANK;

            $this->has_children && $type = AdminPageTypeEnum::FOLDER;

            $this->is_index && $type = AdminPageTypeEnum::HOME;
            $this->is_error && $type = AdminPageTypeEnum::ERROR;

            // TODO: добавить проверку на категорию

            return $type;
        })->shouldCache();
    }
    */

    protected function casts(): array
    {
        return [
            PageDictionary::FIELD_STATUS => PageStatusEnum::class,

            ...parent::casts(),
        ];
    }

    protected static function newFactory(): PageFactory
    {
        return PageFactory::new();
    }
}
