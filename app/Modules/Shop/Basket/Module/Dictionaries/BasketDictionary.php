<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;
use Shop\Coupon\Module\Dictionaries\CouponDictionary;
use Shop\Discount\Module\Dictionaries\DiscountDictionary;
use Shop\Order\Module\Dictionaries\OrderDictionary;
use Shop\Product\Module\Dictionaries\ProductDictionary;

class BasketDictionary extends AbstractDictionary
{
    public const string TABLE = 'shop_baskets';

    public const string TABLE_LOG = 'shop_basket_logs';

    public const string MORPH_ALIAS = 'basket';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_RELATION_ID = 'basket_id';

    public const string FIELD_SESSION_ID = ModelDictionary::FIELD_SESSION_ID;

    // RELATIONSHIP

    public const string RELATIONSHIP_SELF = self::MORPH_ALIAS;

    public const string RELATIONSHIP_SELF_LIST = 'basketList';

    public const string RELATIONSHIP_BASKET_PRODUCT_LIST = BasketProductDictionary::RELATIONSHIP_SELF_LIST;

    public const string RELATIONSHIP_BASKET_PRODUCT_LIST_WITH_PRODUCT =
        self::RELATIONSHIP_BASKET_PRODUCT_LIST.'.'.ProductDictionary::RELATIONSHIP_SELF;

    public const string RELATIONSHIP_BASKET_COUPON_LIST = BasketCouponDictionary::RELATIONSHIP_SELF_LIST;

    public const string RELATIONSHIP_BASKET_COUPON_LIST_WITH_COUPON =
        self::RELATIONSHIP_BASKET_COUPON_LIST.'.'.CouponDictionary::RELATIONSHIP_SELF;

    public const string RELATIONSHIP_BASKET_DISCOUNT_LIST = BasketDiscountDictionary::RELATIONSHIP_SELF_LIST;

    public const string RELATIONSHIP_BASKET_DISCOUNT_LIST_WITH_DISCOUNT =
        self::RELATIONSHIP_BASKET_DISCOUNT_LIST.'.'.DiscountDictionary::RELATIONSHIP_SELF;

    public const string RELATIONSHIP_BASKET_ORDER = OrderDictionary::RELATIONSHIP_SELF;
}
