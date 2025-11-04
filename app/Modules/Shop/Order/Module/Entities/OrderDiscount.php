<?php

declare(strict_types=1);

namespace Shop\Order\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Shop\Discount\Module\Dictionaries\DiscountDictionary;
use Shop\Discount\Module\Entities\Discount;
use Shop\Order\Database\Factories\OrderDiscountFactory;
use Shop\Order\Module\Dictionaries\OrderDictionary;
use Shop\Order\Module\Dictionaries\OrderDiscountDictionary;
use Shop\Order\Module\Dictionaries\OrderDiscountProductDictionary;

/**
 * @mixin IdeHelperOrderDiscount
 */
class OrderDiscount extends AbstractEntity
{
    use DeleteAt;
    use HasAlias;
    use HasFactory;

    public const string MORPH_ALIAS = OrderDiscountDictionary::MORPH_ALIAS;

    protected $table = OrderDiscountDictionary::TABLE;

    protected $fillable = [
        DiscountDictionary::FIELD_RELATION_ID,

        OrderDiscountDictionary::FIELD_TITLE,
        OrderDiscountDictionary::FIELD_APPLIED_VALUE,
    ];

    protected $guarded = [
        OrderDiscountDictionary::FIELD_ID,
        OrderDictionary::FIELD_RELATION_ID,

        DiscountDictionary::FIELD_RELATION_ID,
    ];

    protected $hidden = [
        OrderDiscountDictionary::FIELD_ID,
        OrderDictionary::FIELD_RELATION_ID,

        ModelDictionary::FIELD_PIVOT,
    ];

    protected $with = [OrderDiscountDictionary::RELATIONSHIP_PRODUCT_LIST];

    protected $appends = [OrderDiscountDictionary::FIELD_APPENDS_AMOUNT_APPLIED_VALUE];

    public function getOrderId(): string
    {
        return $this->getAttribute(OrderDictionary::FIELD_RELATION_ID);
    }

    public function getDiscountId(): string
    {
        return $this->getAttribute(DiscountDictionary::FIELD_RELATION_ID);
    }

    public function getAmountAppliedValueAttribute(): int
    {
        return $this->productList->sum(OrderDiscountProductDictionary::FIELD_APPLIED_VALUE);
    }

    public function discount(): BelongsTo
    {
        return $this->belongsTo(Discount::class, DiscountDictionary::FIELD_RELATION_ID)->latest();
    }

    public function productList(): HasMany
    {
        return $this->hasMany(OrderDiscountProduct::class, OrderDiscountDictionary::FIELD_RELATION_ID);
    }

    protected function casts(): array
    {
        return [
            OrderDiscountDictionary::FIELD_APPLIED_VALUE => 'integer',

            ...parent::casts(),
        ];
    }

    protected static function newFactory(): OrderDiscountFactory
    {
        return OrderDiscountFactory::new();
    }
}
