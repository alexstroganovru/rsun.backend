<?php

declare(strict_types=1);

namespace Shop\Order\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\Traits\HasAlias;
use App\Models\Traits\Money\Currency;
use App\Models\Traits\Money\Price;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Shop\Order\Database\Factories\OrderProductFactory;
use Shop\Order\Module\Dictionaries\OrderDictionary;
use Shop\Order\Module\Dictionaries\OrderProductDictionary;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;

/**
 * @mixin IdeHelperOrderProduct
 */
class OrderProduct extends AbstractEntity
{
    use Currency;
    use HasAlias;
    use HasFactory;
    use Price;

    public const string MORPH_ALIAS = OrderProductDictionary::MORPH_ALIAS;

    protected $table = OrderProductDictionary::TABLE;

    protected $fillable = [
        ProductDictionary::FIELD_RELATION_ID,

        OrderProductDictionary::FIELD_TITLE,
        OrderProductDictionary::FIELD_ANNOTATION,

        OrderProductDictionary::FIELD_BASE_PRICE,
        OrderProductDictionary::FIELD_PRICE,
        OrderProductDictionary::FIELD_CURRENCY,

        OrderProductDictionary::FIELD_QUANTITY,
    ];

    protected $guarded = [
        OrderProductDictionary::FIELD_ID,
        OrderDictionary::FIELD_RELATION_ID,
        ProductDictionary::FIELD_RELATION_ID,
    ];

    protected $hidden = [
        OrderProductDictionary::FIELD_ID,
        OrderDictionary::FIELD_RELATION_ID,
        ProductDictionary::FIELD_RELATION_ID,
        ModelDictionary::FIELD_PIVOT,
    ];

    public function getOrderId(): string
    {
        return $this->getAttribute(OrderDictionary::FIELD_RELATION_ID);
    }

    public function getProductId(): ?string
    {
        return $this->getAttribute(ProductDictionary::FIELD_RELATION_ID);
    }

    public function hasProduct(): Attribute
    {
        return Attribute::make(get: fn (): bool => ! blank($this->getProductId()));
    }

    public function getAmountAttribute(): int
    {
        return $this->price * $this->quantity;
    }

    public function getAmountFloatAttribute(): float
    {
        return floatAmount($this->amount);
    }

    public function getBasePriceFloatAttribute(): ?float
    {
        return floatAmount($this->getAttribute(OrderProductDictionary::FIELD_BASE_PRICE));
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, ProductDictionary::FIELD_RELATION_ID)->latest();
    }

    protected function casts(): array
    {
        return [
            OrderProductDictionary::FIELD_BASE_PRICE => 'integer',
            OrderProductDictionary::FIELD_PRICE => 'integer',

            OrderProductDictionary::FIELD_QUANTITY => 'integer',

            ...parent::casts(),
        ];
    }

    protected static function newFactory(): OrderProductFactory
    {
        return OrderProductFactory::new();
    }
}
