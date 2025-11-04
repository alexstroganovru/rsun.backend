<?php

declare(strict_types=1);

namespace Shop\Order\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class OrderCouponDictionary extends AbstractDictionary
{
    public const string TABLE = 'shop_order_coupons';

    public const string MORPH_ALIAS = 'order_coupon';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_RELATION_ID = 'order_coupon_id';

    public const string FIELD_TITLE = ModelDictionary::FIELD_TITLE;

    public const string FIELD_APPLIED_VALUE = 'applied_value';

    public const string FIELD_APPENDS_AMOUNT_APPLIED_VALUE = 'amount_applied_value';

    // RELATIONSHIP

    public const string RELATIONSHIP_SELF_LIST = 'couponList';

    public const string RELATIONSHIP_PRODUCT_LIST = OrderProductDictionary::RELATIONSHIP_SELF_LIST;
}
