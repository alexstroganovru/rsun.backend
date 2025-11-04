<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Entities;

use App\Models\Contracts\HasLog;
use App\Models\Traits\Date\CreatedAt;
use App\Models\Traits\HasAlias;
use App\Models\Traits\HasSession;
use App\Models\Traits\User\HasUser;
use DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Shop\Basket\Database\Factories\BasketFactory;
use Shop\Basket\Module\Data\Basket\BasketAmountsData;
use Shop\Basket\Module\Dictionaries\BasketCouponDictionary;
use Shop\Basket\Module\Dictionaries\BasketDictionary;
use Shop\Basket\Module\Dictionaries\BasketDiscountDictionary;
use Shop\Basket\Module\Dictionaries\BasketProductDictionary;
use Shop\Order\Module\Entities\Order;

/**
 * @mixin IdeHelperBasket
 */
class Basket extends AbstractEntity implements HasLog
{
    use CreatedAt;
    use HasAlias;
    use HasFactory;
    use HasSession;
    use HasUser;

    public const string MORPH_ALIAS = BasketDictionary::MORPH_ALIAS;

    protected $table = BasketDictionary::TABLE;

    protected $fillable = [BasketDictionary::FIELD_SESSION_ID];

    public function getHasOrderAttribute(): bool
    {
        return $this->order()->exists();
    }

    public function getAmountsAttribute(): BasketAmountsData
    {
        $result = DB::table(BasketProductDictionary::TABLE)
            ->select(BasketDictionary::FIELD_RELATION_ID, DB::raw(sprintf(
                'COALESCE(SUM(%s*%s), 0) as products',
                BasketProductDictionary::FIELD_PRICE,
                BasketProductDictionary::FIELD_QUANTITY
            )))
            ->addSelect([
                'discounts' => DB::table(BasketDiscountDictionary::TABLE)
                    ->selectRaw(sprintf('COALESCE(SUM(%s), 0)', BasketDiscountDictionary::FIELD_APPLIED_VALUE))
                    ->whereColumn(
                        BasketDictionary::FIELD_RELATION_ID,
                        sprintf('%s.%s', BasketProductDictionary::TABLE, BasketDictionary::FIELD_RELATION_ID),
                    )
                    ->limit(1),
                'coupons' => DB::table(BasketCouponDictionary::TABLE)
                    ->selectRaw(sprintf('COALESCE(SUM(%s), 0)', BasketCouponDictionary::FIELD_APPLIED_VALUE))
                    ->whereColumn(
                        BasketDictionary::FIELD_RELATION_ID,
                        sprintf('%s.%s', BasketProductDictionary::TABLE, BasketDictionary::FIELD_RELATION_ID)
                    )
                    ->limit(1),
            ])
            ->where(BasketDictionary::FIELD_RELATION_ID, $this->getKey())
            ->groupBy(BasketDictionary::FIELD_RELATION_ID)
            ->first();

        return BasketAmountsData::from($result === null ? [] : [
            'products' => $result->products,
            'discounts' => $result->discounts,
            'coupons' => $result->coupons,
        ]);
    }

    public function logList(): HasMany
    {
        return $this->hasMany(BasketLog::class, BasketDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }

    public function order(): HasOne
    {
        return $this->hasOne(Order::class, BasketDictionary::FIELD_RELATION_ID);
    }

    public function productAllList(): HasMany
    {
        return $this->hasMany(BasketProduct::class, BasketDictionary::FIELD_RELATION_ID);
    }

    public function productList(): HasMany
    {
        return $this->productAllList()->where(BasketProductDictionary::FIELD_QUANTITY, '>', 0);
    }

    public function couponList(): HasMany
    {
        return $this->hasMany(BasketCoupon::class, BasketDictionary::FIELD_RELATION_ID);
    }

    public function discountList(): HasMany
    {
        return $this->hasMany(BasketDiscount::class, BasketDictionary::FIELD_RELATION_ID);
    }

    protected static function newFactory(): BasketFactory
    {
        return BasketFactory::new();
    }
}
