<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Shop\Basket\Database\Factories\BasketCouponFactory;
use Shop\Basket\Module\Dictionaries\BasketCouponDictionary;
use Shop\Basket\Module\Dictionaries\BasketDictionary;
use Shop\Coupon\Module\Dictionaries\CouponDictionary;
use Shop\Coupon\Module\Entities\Coupon;

/**
 * @mixin IdeHelperBasketCoupon
 */
class BasketCoupon extends AbstractEntity
{
    use DeleteAt;
    use HasAlias;
    use HasFactory;

    public const string MORPH_ALIAS = BasketCouponDictionary::MORPH_ALIAS;

    protected $table = BasketCouponDictionary::TABLE;

    protected $fillable = [
        CouponDictionary::FIELD_RELATION_ID,

        BasketCouponDictionary::FIELD_TITLE,
        BasketCouponDictionary::FIELD_APPLIED_VALUE,
    ];

    protected $guarded = [
        BasketCouponDictionary::FIELD_ID,
        BasketDictionary::FIELD_RELATION_ID,

        CouponDictionary::FIELD_RELATION_ID,
    ];

    protected $hidden = [
        BasketCouponDictionary::FIELD_ID,
        BasketDictionary::FIELD_RELATION_ID,

        ModelDictionary::FIELD_PIVOT,
    ];

    public function getBasketId(): string
    {
        return $this->getAttribute(BasketDictionary::FIELD_RELATION_ID);
    }

    public function getCouponId(): string
    {
        return $this->getAttribute(CouponDictionary::FIELD_RELATION_ID);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class, CouponDictionary::FIELD_RELATION_ID)->latest();
    }

    protected function casts(): array
    {
        return [
            BasketCouponDictionary::FIELD_APPLIED_VALUE => 'integer',

            ...parent::casts(),
        ];
    }

    protected static function newFactory(): BasketCouponFactory
    {
        return BasketCouponFactory::new();
    }
}
