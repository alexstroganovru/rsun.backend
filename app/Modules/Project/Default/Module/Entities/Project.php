<?php

declare(strict_types=1);

namespace Project\Default\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Enums\LanguageEnum;
use App\Models\Contracts\HasLog;
use App\Models\Contracts\HasStatus;
use App\Models\Traits\HasAlias;
use App\Models\Traits\Language;
use App\Models\Traits\Slug\HasSlug;
use App\Models\Traits\UseUuid;
use Default\Page\Module\Entities\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Media\Default\Module\Entities\Contracts\HasMedia;
use Project\Default\Database\Factories\ProjectFactory;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Enums\ProjectStatusEnum;
use Project\Default\Module\Enums\ProjectTemplateEnum;
use Project\Default\Module\Events\ProjectCreated;
use Project\Menu\Module\Entities\ProjectMenu;
use Project\Product\Module\Entities\ProjectProduct;
use Shop\Basket\Module\Dictionaries\BasketDictionary;
use Shop\Basket\Module\Entities\Basket;
use Shop\Order\Module\Dictionaries\OrderDictionary;
use Shop\Order\Module\Entities\Order;
use Spatie\Multitenancy\Models\Tenant;

/**
 * @method Builder|static domain(string $domain)
 *
 * @mixin IdeHelperProject
 */
class Project extends Tenant implements HasLog, HasMedia, HasStatus
{
    use HasAlias;
    use HasFactory;
    use HasSlug;
    use Language;
    use SoftDeletes;
    use Traits\Caching;
    use Traits\Media;
    use UseUuid;

    public const string MORPH_ALIAS = ProjectDictionary::MORPH_ALIAS;

    protected $table = ProjectDictionary::TABLE;

    protected $fillable = [
        ProjectDictionary::FIELD_TITLE,

        ProjectDictionary::FIELD_DATABASE,

        ProjectDictionary::FIELD_DOMAIN,
        ProjectDictionary::FIELD_SSL,

        ProjectDictionary::FIELD_TEMPLATE,

        ProjectDictionary::FIELD_INDEX_PAGE_ID,
        ProjectDictionary::FIELD_ERROR_PAGE_ID,
    ];

    protected $guarded = [
        ProjectDictionary::FIELD_ID,
        ProjectDictionary::FIELD_DATABASE,
    ];

    protected $hidden = [
        ProjectDictionary::FIELD_ID,
        ProjectDictionary::FIELD_DATABASE,

        ProjectDictionary::FIELD_INDEX_PAGE_ID,
        ProjectDictionary::FIELD_ERROR_PAGE_ID,
    ];

    protected $dispatchesEvents = [ModelDictionary::EVENT_BASE_CREATED => ProjectCreated::class];

    public function canMassChangeSlug(): bool
    {
        return true;
    }

    public function getFieldBySlug(): string|int
    {
        return ProjectDictionary::FIELD_TITLE;
    }

    public function getIdAttribute(): string
    {
        return $this->getKey(); // Added for normal operation of multitenancy
    }

    public function statusList(): HasMany
    {
        return $this->hasMany(ProjectStatus::class, ProjectDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastStatus(): HasOne
    {
        return $this->statusList()->one();
    }

    public function logList(): HasMany
    {
        return $this->hasMany(ProjectLog::class, ProjectDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }

    public function pageIndex(): BelongsTo
    {
        return $this->belongsTo(Page::class, ProjectDictionary::FIELD_INDEX_PAGE_ID);
    }

    public function pageError(): BelongsTo
    {
        return $this->belongsTo(Page::class, ProjectDictionary::FIELD_ERROR_PAGE_ID);
    }

    public function page(): HasOne
    {
        return $this->pageList()->one();
    }

    public function pageList(): HasMany
    {
        return $this->hasMany(Page::class, ProjectDictionary::FIELD_RELATION_ID);
    }

    public function product(): HasOne
    {
        return $this->productList()->one();
    }

    public function productList(): HasMany
    {
        return $this->hasMany(ProjectProduct::class, ProjectDictionary::FIELD_RELATION_ID);
    }

    public function menu(): HasOne
    {
        return $this->menuList()->one();
    }

    public function menuList(): HasMany
    {
        return $this->hasMany(ProjectMenu::class, ProjectDictionary::FIELD_RELATION_ID);
    }

    public function basketList(): BelongsToMany
    {
        return $this->belongsToMany(
            Basket::class,
            ProjectDictionary::RELATIONSHIP_MANY_BASKETS,
            ProjectDictionary::FIELD_RELATION_ID,
            BasketDictionary::FIELD_RELATION_ID,
        );
    }

    public function orderList(): BelongsToMany
    {
        return $this->belongsToMany(
            Order::class,
            ProjectDictionary::RELATIONSHIP_MANY_ORDERS,
            ProjectDictionary::FIELD_RELATION_ID,
            OrderDictionary::FIELD_RELATION_ID,
        );
    }

    public function scopeDomain(Builder $query, string $domain): Builder
    {
        return $query->where(ProjectDictionary::FIELD_DOMAIN, $domain);
    }

    protected function casts(): array
    {
        return [
            ModelDictionary::FIELD_LANGUAGE => LanguageEnum::class,

            ProjectDictionary::FIELD_SSL => 'boolean',

            ProjectDictionary::FIELD_TEMPLATE => ProjectTemplateEnum::class,

            ProjectDictionary::FIELD_STATUS => ProjectStatusEnum::class,

            ...parent::casts(),
        ];
    }

    protected static function newFactory(): ProjectFactory
    {
        return ProjectFactory::new();
    }
}
