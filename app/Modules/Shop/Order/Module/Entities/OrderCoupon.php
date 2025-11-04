<?php

declare(strict_types=1);

namespace Shop\Order\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Shop\Coupon\Module\Dictionaries\CouponDictionary;
use Shop\Coupon\Module\Entities\Coupon;
use Shop\Order\Database\Factories\OrderCouponFactory;
use Shop\Order\Module\Dictionaries\OrderCouponDictionary;
use Shop\Order\Module\Dictionaries\OrderDictionary;

/**
 * @mixin IdeHelperOrderCoupon
 */
class OrderCoupon extends AbstractEntity
{
    use DeleteAt;
    use HasAlias;
    use HasFactory;

    public const string MORPH_ALIAS = OrderCouponDictionary::MORPH_ALIAS;

    protected $table = OrderCouponDictionary::TABLE;

    protected $fillable = [
        CouponDictionary::FIELD_RELATION_ID,

        OrderCouponDictionary::FIELD_TITLE,
        OrderCouponDictionary::FIELD_APPLIED_VALUE,
    ];

    protected $guarded = [
        OrderCouponDictionary::FIELD_ID,
        OrderDictionary::FIELD_RELATION_ID,

        CouponDictionary::FIELD_RELATION_ID,
    ];

    protected $hidden = [
        OrderCouponDictionary::FIELD_ID,
        OrderDictionary::FIELD_RELATION_ID,

        ModelDictionary::FIELD_PIVOT,
    ];

    protected $with = [OrderCouponDictionary::RELATIONSHIP_PRODUCT_LIST];

    protected $appends = [OrderCouponDictionary::FIELD_APPENDS_AMOUNT_APPLIED_VALUE];

    public function getOrderId(): string
    {
        return $this->getAttribute(OrderDictionary::FIELD_RELATION_ID);
    }

    public function getCouponId(): string
    {
        return $this->getAttribute(CouponDictionary::FIELD_RELATION_ID);
    }

    public function getAmountAppliedValueAttribute(): int
    {
        return $this->productList->sum(OrderCouponDictionary::FIELD_APPLIED_VALUE);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class, CouponDictionary::FIELD_RELATION_ID)->latest();
    }

    public function productList(): HasMany
    {
        return $this->hasMany(OrderCouponProduct::class, OrderCouponDictionary::FIELD_RELATION_ID);
    }

    protected function casts(): array
    {
        return [
            OrderCouponDictionary::FIELD_APPLIED_VALUE => 'integer',

            ...parent::casts(),
        ];
    }

    protected static function newFactory(): OrderCouponFactory
    {
        return OrderCouponFactory::new();
    }
}
