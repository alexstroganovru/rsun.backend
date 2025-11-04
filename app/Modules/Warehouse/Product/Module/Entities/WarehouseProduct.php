<?php

declare(strict_types=1);

namespace Warehouse\Product\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\Contracts\HasLog;
use App\Models\Contracts\HasStatus;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use App\Models\Traits\HasParent;
use App\Models\Traits\Money\Currency;
use App\Models\Traits\Money\Price;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;
use Warehouse\Default\Module\Dictionaries\WarehouseDictionary;
use Warehouse\Product\Database\Factories\WarehouseProductFactory;
use Warehouse\Product\Module\Dictionaries\WarehouseProductDictionary;
use Warehouse\Product\Module\Enums\WarehouseProductStatusEnum;
use Warehouse\Product\Module\Events\WarehouseProductCreated;

/**
 * @mixin IdeHelperWarehouseProduct
 */
class WarehouseProduct extends AbstractEntity implements HasLog, HasStatus
{
    use Currency;
    use DeleteAt;
    use HasAlias;
    use HasFactory;
    use HasParent;
    use Price;
    use Traits\Caching;

    public const string MORPH_ALIAS = WarehouseProductDictionary::MORPH_ALIAS;

    protected $fillable = [
        WarehouseDictionary::FIELD_RELATION_ID,

        ProductDictionary::FIELD_RELATION_ID,

        WarehouseProductDictionary::FIELD_PARENT_ID,

        WarehouseProductDictionary::FIELD_IDENTIFIER,
        WarehouseProductDictionary::FIELD_TITLE,
        WarehouseProductDictionary::FIELD_PRICE,
        WarehouseProductDictionary::FIELD_QUANTITY,
    ];

    protected $guarded = [
        WarehouseProductDictionary::FIELD_ID,
        WarehouseProductDictionary::FIELD_PARENT_ID,

        WarehouseDictionary::FIELD_RELATION_ID,

        ProductDictionary::FIELD_RELATION_ID,
    ];

    protected $hidden = [
        WarehouseProductDictionary::FIELD_ID,
        WarehouseDictionary::FIELD_RELATION_ID,

        ProductDictionary::FIELD_RELATION_ID,

        ModelDictionary::FIELD_PIVOT,
    ];

    protected $with = [WarehouseProductDictionary::RELATIONSHIP_PRODUCT];

    protected $appends = [WarehouseProductDictionary::FIELD_APPENDS_PRODUCT];

    protected $dispatchesEvents = [ModelDictionary::EVENT_BASE_CREATED => WarehouseProductCreated::class];

    public function getWarehouseId(): string
    {
        return $this->getAttribute(WarehouseDictionary::FIELD_RELATION_ID);
    }

    public function getProductId(): string
    {
        return $this->getAttribute(ProductDictionary::FIELD_RELATION_ID);
    }

    public function getProductAttribute(): ?Product
    {
        $product = $this->generateProductCache();

        $this->setRelation(WarehouseProductDictionary::RELATIONSHIP_PRODUCT, $product);

        return $product;
    }

    public function statusList(): HasMany
    {
        return $this->hasMany(WarehouseProductStatus::class, WarehouseProductDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastStatus(): HasOne
    {
        return $this->statusList()->one();
    }

    public function logList(): HasMany
    {
        return $this->hasMany(WarehouseProductLog::class, WarehouseProductDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, ProductDictionary::FIELD_RELATION_ID);
    }

    protected function casts(): array
    {
        return [
            WarehouseProductDictionary::FIELD_PRICE => 'integer',
            WarehouseProductDictionary::FIELD_QUANTITY => 'integer',

            WarehouseProductDictionary::FIELD_STATUS => WarehouseProductStatusEnum::class,

            ...parent::casts(),
        ];
    }

    protected static function newFactory(): WarehouseProductFactory
    {
        return WarehouseProductFactory::new();
    }
}
