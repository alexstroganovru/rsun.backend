<?php

declare(strict_types=1);

namespace Shop\Order\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class OrderCouponProductDictionary extends AbstractDictionary
{
    public const string TABLE = 'shop_order_coupon_products';

    public const string MORPH_ALIAS = 'order_coupon_product';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_APPLIED_VALUE = 'applied_value';
}
