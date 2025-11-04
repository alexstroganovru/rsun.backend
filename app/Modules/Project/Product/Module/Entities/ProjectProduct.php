<?php

declare(strict_types=1);

namespace Project\Product\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\Contracts\HasLog;
use App\Models\Contracts\HasStatus;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use App\Models\Traits\HasParent;
use App\Models\Traits\Money\Currency;
use App\Models\Traits\Money\Price;
use Default\Page\Module\Dictionaries\PageDictionary;
use Default\Page\Module\Entities\Page;
use Default\Seo\Module\Entities\Contracts\HasBreadcrumbs;
use Default\Seo\Module\Entities\Contracts\HasSeo;
use Default\Seo\Module\Entities\Traits\HasBreadcrumbs as HasBreadcrumbsTrait;
use Default\Seo\Module\Entities\Traits\HasSeo as HasSeoTrait;
use Default\Url\Module\Entities\Contracts\HasUrl;
use Default\Url\Module\Entities\Traits\HasUrl as HasUrlTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Kalnoy\Nestedset\NestedSet;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Product\Database\Factories\ProjectProductFactory;
use Project\Product\Module\Dictionaries\ProjectProductDictionary;
use Project\Product\Module\Enums\ProjectProductStatusEnum;
use Project\Product\Module\Events\ProjectProductCreated;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;
use Spatie\MediaLibrary\HasMedia;
use Warehouse\Product\Module\Dictionaries\WarehouseProductDictionary;
use Warehouse\Product\Module\Entities\WarehouseProduct;

/**
 * @mixin IdeHelperProjectProduct
 */
class ProjectProduct extends AbstractEntity implements HasBreadcrumbs, HasLog, HasMedia, HasSeo, HasStatus, HasUrl
{
    use Currency;
    use DeleteAt;
    use HasAlias;
    use HasBreadcrumbsTrait;
    use HasFactory;
    use HasParent;
    use HasSeoTrait;
    use HasUrlTrait;
    use Price;
    use Traits\Caching;
    use Traits\Media;

    public const string MORPH_ALIAS = ProjectProductDictionary::MORPH_ALIAS;

    protected $fillable = [
        ProjectProductDictionary::FIELD_PARENT_ID,

        PageDictionary::FIELD_RELATION_ID,

        ProductDictionary::FIELD_RELATION_ID,

        NestedSet::LFT,
        NestedSet::RGT,

        ProjectProductDictionary::FIELD_TITLE,
        ProjectProductDictionary::FIELD_ANNOTATION,
        ProjectProductDictionary::FIELD_DESCRIPTION,

        ProjectProductDictionary::FIELD_ARTICLE,
        ProjectProductDictionary::FIELD_VARIANT,

        ProjectProductDictionary::FIELD_SPECIFICATION,

        ProjectProductDictionary::FIELD_MINIMAL,

        ProjectProductDictionary::FIELD_UNIT,

        ProjectProductDictionary::FIELD_PRICE,
        ProjectProductDictionary::FIELD_CURRENCY,
    ];

    protected $guarded = [
        ProjectProductDictionary::FIELD_ID,
        ProjectProductDictionary::FIELD_PARENT_ID,

        ProjectDictionary::FIELD_RELATION_ID,
        PageDictionary::FIELD_RELATION_ID,

        ProductDictionary::FIELD_RELATION_ID,
    ];

    protected $hidden = [
        ProjectProductDictionary::FIELD_ID,

        ProjectDictionary::FIELD_RELATION_ID,
        PageDictionary::FIELD_RELATION_ID,

        ProductDictionary::FIELD_RELATION_ID,

        ModelDictionary::FIELD_PIVOT,
    ];

    protected $with = [ProjectProductDictionary::RELATIONSHIP_PRODUCT];

    protected $appends = [ProjectProductDictionary::FIELD_APPENDS_PRODUCT];

    protected $dispatchesEvents = [ModelDictionary::EVENT_BASE_CREATED => ProjectProductCreated::class];

    public function getProjectId(): string
    {
        return $this->getAttribute(ProjectDictionary::FIELD_RELATION_ID);
    }

    public function getPageId(): string
    {
        return $this->getAttribute(PageDictionary::FIELD_RELATION_ID);
    }

    public function getProductId(): string
    {
        return $this->getAttribute(ProductDictionary::FIELD_RELATION_ID);
    }

    public function getProductAttribute(): ?Product
    {
        $product = $this->generateProductCache();

        $this->setRelation(ProjectProductDictionary::RELATIONSHIP_PRODUCT, $product);

        return $product;
    }

    public function getInStockAttribute(): int
    {
        return $this->loadSum(
            ProductDictionary::RELATIONSHIP_WAREHOUSE_PRODUCT_LIST,
            WarehouseProductDictionary::FIELD_QUANTITY
        )->warehouse_product_list_sum_quantity ?? 0;
    }

    public function statusList(): HasMany
    {
        return $this->hasMany(ProjectProductStatus::class, ProjectProductDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastStatus(): HasOne
    {
        return $this->statusList()->one();
    }

    public function logList(): HasMany
    {
        return $this->hasMany(ProjectProductLog::class, ProjectProductDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class, PageDictionary::FIELD_RELATION_ID);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, ProductDictionary::FIELD_RELATION_ID);
    }

    public function warehouseProductList(): HasMany
    {
        return $this->hasMany(
            WarehouseProduct::class,
            ProductDictionary::FIELD_RELATION_ID,
            ProductDictionary::FIELD_RELATION_ID
        );
    }

    protected function casts(): array
    {
        return [
            ProjectProductDictionary::FIELD_MINIMAL => 'integer',
            ProjectProductDictionary::FIELD_PRICE => 'integer',

            ProjectProductDictionary::FIELD_STATUS => ProjectProductStatusEnum::class,

            ...parent::casts(),
        ];
    }

    protected static function newFactory(): ProjectProductFactory
    {
        return ProjectProductFactory::new();
    }
}
