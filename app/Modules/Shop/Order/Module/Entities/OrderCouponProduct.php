<?php

declare(strict_types=1);

namespace Shop\Order\Module\Entities;

use App\Dictionaries\ModelDictionary;
use Shop\Order\Module\Dictionaries\OrderCouponDictionary;
use Shop\Order\Module\Dictionaries\OrderCouponProductDictionary;
use Shop\Order\Module\Dictionaries\OrderDiscountProductDictionary;
use Shop\Order\Module\Dictionaries\OrderProductDictionary;

/**
 * @mixin IdeHelperOrderCouponProduct
 */
class OrderCouponProduct extends AbstractEntity
{
    public $timestamps = false;

    protected $table = OrderCouponProductDictionary::TABLE;

    protected $fillable = [
        OrderProductDictionary::FIELD_RELATION_ID,
        OrderCouponProductDictionary::FIELD_APPLIED_VALUE,
    ];

    protected $guarded = [
        OrderDiscountProductDictionary::FIELD_ID,

        OrderCouponDictionary::FIELD_RELATION_ID,
        OrderProductDictionary::FIELD_RELATION_ID,
    ];

    protected $hidden = [
        OrderDiscountProductDictionary::FIELD_ID,

        OrderCouponDictionary::FIELD_RELATION_ID,
        OrderProductDictionary::FIELD_RELATION_ID,

        ModelDictionary::FIELD_PIVOT,
    ];

    public function getOrderCouponId(): string
    {
        return $this->getAttribute(OrderCouponDictionary::FIELD_RELATION_ID);
    }

    public function getOrderProductId(): string
    {
        return $this->getAttribute(OrderProductDictionary::FIELD_RELATION_ID);
    }

    protected function casts(): array
    {
        return [OrderCouponProductDictionary::FIELD_APPLIED_VALUE => 'integer'];
    }
}
