<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\Traits\HasAlias;
use App\Models\Traits\Money\Currency;
use App\Models\Traits\Money\Price;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Shop\Basket\Database\Factories\BasketProductFactory;
use Shop\Basket\Module\Dictionaries\BasketDictionary;
use Shop\Basket\Module\Dictionaries\BasketProductDictionary;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;

/**
 * @mixin IdeHelperBasketProduct
 */
class BasketProduct extends AbstractEntity
{
    use Currency;
    use HasAlias;
    use HasFactory;
    use Price;

    public const string MORPH_ALIAS = BasketProductDictionary::MORPH_ALIAS;

    protected $table = BasketProductDictionary::TABLE;

    protected $fillable = [
        ProductDictionary::FIELD_RELATION_ID,

        BasketProductDictionary::FIELD_TITLE,
        BasketProductDictionary::FIELD_ANNOTATION,

        BasketProductDictionary::FIELD_PRICE,
        BasketProductDictionary::FIELD_QUANTITY,
    ];

    protected $guarded = [
        BasketProductDictionary::FIELD_ID,
        BasketDictionary::FIELD_RELATION_ID,

        ProductDictionary::FIELD_RELATION_ID,
    ];

    protected $hidden = [
        BasketProductDictionary::FIELD_ID,
        BasketDictionary::FIELD_RELATION_ID,

        ModelDictionary::FIELD_PIVOT,
    ];

    public function getBasketId(): string
    {
        return $this->getAttribute(BasketDictionary::FIELD_RELATION_ID);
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

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, ProductDictionary::FIELD_RELATION_ID)->latest();
    }

    protected function casts(): array
    {
        return [
            BasketProductDictionary::FIELD_PRICE => 'integer',
            BasketProductDictionary::FIELD_QUANTITY => 'integer',

            ...parent::casts(),
        ];
    }

    protected static function newFactory(): BasketProductFactory
    {
        return BasketProductFactory::new();
    }
}
