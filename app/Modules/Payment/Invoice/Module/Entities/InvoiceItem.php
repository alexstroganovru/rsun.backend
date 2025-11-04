<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use App\Models\Traits\Money\Currency;
use App\Models\Traits\Money\Price;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Payment\Invoice\Database\Factories\InvoiceItemFactory;
use Payment\Invoice\Module\Dictionaries\InvoiceDictionary;
use Payment\Invoice\Module\Dictionaries\InvoiceItemDictionary;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;

/**
 * @mixin IdeHelperInvoiceItem
 */
class InvoiceItem extends AbstractEntity
{
    use Currency;
    use DeleteAt;
    use HasAlias;
    use HasFactory;
    use Price;

    public const string MORPH_ALIAS = InvoiceItemDictionary::MORPH_ALIAS;

    protected $table = InvoiceItemDictionary::TABLE;

    protected $fillable = [
        ProductDictionary::FIELD_RELATION_ID,

        InvoiceItemDictionary::FIELD_TITLE,
        InvoiceItemDictionary::FIELD_ANNOTATION,

        InvoiceItemDictionary::FIELD_PRICE,
        InvoiceItemDictionary::FIELD_DISCOUNT,
        InvoiceItemDictionary::FIELD_QUANTITY,
    ];

    protected $appends = [
        InvoiceItemDictionary::FIELD_APPENDS_AMOUNT,
        InvoiceItemDictionary::FIELD_APPENDS_HAS_PRODUCT,
    ];

    protected $guarded = [
        InvoiceItemDictionary::FIELD_ID,
        InvoiceDictionary::FIELD_RELATION_ID,

        ProductDictionary::FIELD_RELATION_ID,
    ];

    protected $hidden = [
        InvoiceItemDictionary::FIELD_ID,
        InvoiceDictionary::FIELD_RELATION_ID,

        ProductDictionary::FIELD_RELATION_ID,

        ModelDictionary::FIELD_PIVOT,
    ];

    public function getAmountAttribute(): int
    {
        return ($this->price - $this->discount) * $this->quantity;
    }

    public function getAmountFloatAttribute(): float
    {
        return floatAmount($this->amount);
    }

    public function getDiscountFloatAttribute(): float
    {
        return floatAmount($this->discount);
    }

    public function getInvoiceId(): string
    {
        return $this->getAttribute(InvoiceDictionary::FIELD_RELATION_ID);
    }

    public function getProductId(): ?string
    {
        return $this->getAttribute(ProductDictionary::FIELD_RELATION_ID);
    }

    public function hasProduct(): Attribute
    {
        return Attribute::make(get: fn (): bool => ! blank($this->getProductId()));
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, ProductDictionary::FIELD_RELATION_ID)->latest();
    }

    protected function casts(): array
    {
        return [
            InvoiceItemDictionary::FIELD_PRICE => 'integer',
            InvoiceItemDictionary::FIELD_DISCOUNT => 'integer',
            InvoiceItemDictionary::FIELD_QUANTITY => 'integer',

            ...parent::casts(),
        ];
    }

    protected static function newFactory(): InvoiceItemFactory
    {
        return InvoiceItemFactory::new();
    }
}
