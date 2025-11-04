<?php

declare(strict_types=1);

namespace Shop\Product\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\Contracts\HasLog;
use App\Models\Contracts\HasStatus;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use App\Models\Traits\HasParent;
use App\Models\Traits\Money\Currency;
use App\Models\Traits\Money\Price;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Media\Default\Module\Entities\Contracts\HasMedia;
use Project\Product\Module\Entities\ProjectProduct;
use Shop\Brand\Module\Dictionaries\BrandDictionary;
use Shop\Brand\Module\Entities\Brand;
use Shop\Category\Module\Dictionaries\CategoryDictionary;
use Shop\Category\Module\Entities\Category;
use Shop\Order\Module\Entities\OrderProduct;
use Shop\Product\Database\Factories\ProductFactory;
use Shop\Product\Module\Dictionaries\ProductCompositeDictionary;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Dictionaries\ProductFlagDictionary;
use Shop\Product\Module\Entities\Flag\ProductFlag;
use Shop\Product\Module\Entities\Specification\ProductSpecificationValue;
use Shop\Product\Module\Enums\ProductStatusEnum;
use Shop\Product\Module\Events\ProductCreated;
use Warehouse\Product\Module\Dictionaries\WarehouseProductDictionary;
use Warehouse\Product\Module\Entities\WarehouseProduct;

/**
 * @mixin IdeHelperProduct
 */
class Product extends AbstractEntity implements HasLog, HasMedia, HasStatus
{
    use Currency;
    use DeleteAt;
    use HasAlias;
    use HasFactory;
    use HasParent;
    use Price;
    use Traits\Caching;
    use Traits\Media;

    public const string MORPH_ALIAS = ProductDictionary::MORPH_ALIAS;

    protected $table = ProductDictionary::TABLE;

    protected $fillable = [
        ProductDictionary::FIELD_PARENT_ID,

        CategoryDictionary::FIELD_RELATION_ID,
        BrandDictionary::FIELD_RELATION_ID,

        ProductDictionary::FIELD_TITLE,
        ProductDictionary::FIELD_ANNOTATION,
        ProductDictionary::FIELD_DESCRIPTION,

        ProductDictionary::FIELD_ARTICLE,
        ProductDictionary::FIELD_VARIANT,

        ProductDictionary::FIELD_SPECIFICATION,

        ProductDictionary::FIELD_MINIMAL,

        ProductDictionary::FIELD_UNIT,

        ProductDictionary::FIELD_PRICE,
    ];

    protected $hidden = [
        ProductDictionary::FIELD_ID,
        ProductDictionary::FIELD_PARENT_ID,

        CategoryDictionary::FIELD_RELATION_ID,
        BrandDictionary::FIELD_RELATION_ID,
    ];

    protected $with = [
        ProductDictionary::RELATIONSHIP_BRAND,
        ProductDictionary::RELATIONSHIP_FLAG_LIST,
        ProductDictionary::RELATIONSHIP_SPECIFICATION_LIST,
    ];

    protected $appends = [
        ProductDictionary::FIELD_APPENDS_BRAND,
        ProductDictionary::FIELD_APPENDS_FLAG_LIST,
        ProductDictionary::FIELD_APPENDS_SPECIFICATION_LIST,
    ];

    protected $dispatchesEvents = [ModelDictionary::EVENT_BASE_CREATED => ProductCreated::class];

    public function getBrandAttribute(): ?Brand
    {
        $brand = $this->generateBrandCache();

        $this->setRelation(ProductDictionary::RELATIONSHIP_BRAND, $brand);

        return $brand;
    }

    public function getFlagListAttribute(): Collection
    {
        $flagList = $this->generateFlagListCache();

        $this->setRelation(ProductDictionary::RELATIONSHIP_FLAG_LIST, $flagList);

        return $flagList;
    }

    public function getSpecificationListAttribute(): Collection
    {
        $specificationList = $this->generateSpecificationListCache();

        $this->setRelation(ProductDictionary::RELATIONSHIP_SPECIFICATION_LIST, $specificationList);

        return $specificationList;
    }

    public function getInStockAttribute(): int
    {
        return $this->loadSum(
            ProductDictionary::RELATIONSHIP_WAREHOUSE_PRODUCT_LIST,
            WarehouseProductDictionary::FIELD_QUANTITY
        )->warehouse_product_list_sum_quantity ?? 0;
    }

    public function getCategoryId(): ?string
    {
        return $this->getAttribute(CategoryDictionary::FIELD_RELATION_ID);
    }

    public function getBrandId(): ?string
    {
        return $this->getAttribute(BrandDictionary::FIELD_RELATION_ID);
    }

    public function statusList(): HasMany
    {
        return $this->hasMany(ProductStatus::class, ProductDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastStatus(): HasOne
    {
        return $this->statusList()->one();
    }

    public function logList(): HasMany
    {
        return $this->hasMany(ProductLog::class, ProductDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, CategoryDictionary::FIELD_RELATION_ID);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, BrandDictionary::FIELD_RELATION_ID);
    }

    public function flagList(): BelongsToMany
    {
        return $this->belongsToMany(
            ProductFlag::class,
            ProductDictionary::TABLE_MANY_FLAGS,
            ProductDictionary::FIELD_RELATION_ID,
            ProductFlagDictionary::FIELD_RELATION_ID
        );
    }

    public function specificationList(): HasMany
    {
        return $this->hasMany(ProductSpecificationValue::class, ProductDictionary::FIELD_RELATION_ID);
    }

    public function compositeList(): BelongsToMany
    {
        return $this->belongsToMany(
            self::class,
            ProductCompositeDictionary::TABLE,
            ProductDictionary::FIELD_PARENT_ID,
            ProductDictionary::FIELD_RELATION_ID,
        )->withPivot(ProductCompositeDictionary::FIELD_QUANTITY);
    }

    public function orderProductList(): HasMany
    {
        return $this->hasMany(OrderProduct::class, ProductDictionary::FIELD_RELATION_ID);
    }

    public function warehouseProductList(): HasMany
    {
        return $this->hasMany(WarehouseProduct::class, ProductDictionary::FIELD_RELATION_ID);
    }

    public function projectProductList(): HasMany
    {
        return $this->hasMany(ProjectProduct::class, ProductDictionary::FIELD_RELATION_ID);
    }

    protected function getScopeAttributes(): array
    {
        return [ProductDictionary::FIELD_PARENT_ID];
    }

    protected function casts(): array
    {
        return [
            ProductDictionary::FIELD_MINIMAL => 'integer',
            ProductDictionary::FIELD_PRICE => 'integer',

            ProductDictionary::FIELD_STATUS => ProductStatusEnum::class,

            ...parent::casts(),
        ];
    }

    protected static function newFactory(): ProductFactory
    {
        return ProductFactory::new();
    }
}
