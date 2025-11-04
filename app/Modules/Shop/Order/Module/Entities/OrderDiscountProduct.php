<?php

declare(strict_types=1);

namespace Shop\Order\Module\Entities;

use App\Dictionaries\ModelDictionary;
use Shop\Order\Module\Dictionaries\OrderDiscountDictionary;
use Shop\Order\Module\Dictionaries\OrderDiscountProductDictionary;
use Shop\Order\Module\Dictionaries\OrderProductDictionary;

/**
 * @mixin IdeHelperOrderDiscountProduct
 */
class OrderDiscountProduct extends AbstractEntity
{
    public $timestamps = false;

    protected $table = OrderDiscountProductDictionary::TABLE;

    protected $fillable = [
        OrderProductDictionary::FIELD_RELATION_ID,
        OrderDiscountProductDictionary::FIELD_APPLIED_VALUE,
    ];

    protected $guarded = [
        OrderDiscountProductDictionary::FIELD_ID,

        OrderDiscountDictionary::FIELD_RELATION_ID,
        OrderProductDictionary::FIELD_RELATION_ID,
    ];

    protected $hidden = [
        OrderDiscountProductDictionary::FIELD_ID,

        OrderDiscountDictionary::FIELD_RELATION_ID,
        OrderProductDictionary::FIELD_RELATION_ID,

        ModelDictionary::FIELD_PIVOT,
    ];

    public function getOrderDiscountId(): string
    {
        return $this->getAttribute(OrderDiscountDictionary::FIELD_RELATION_ID);
    }

    public function getOrderProductId(): string
    {
        return $this->getAttribute(OrderProductDictionary::FIELD_RELATION_ID);
    }

    protected function casts(): array
    {
        return [OrderDiscountProductDictionary::FIELD_APPLIED_VALUE => 'integer'];
    }
}
