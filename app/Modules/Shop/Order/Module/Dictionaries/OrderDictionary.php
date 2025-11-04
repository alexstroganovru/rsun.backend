<?php

declare(strict_types=1);

namespace Shop\Order\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;
use Payment\Invoice\Module\Dictionaries\InvoiceDictionary;
use Shop\Coupon\Module\Dictionaries\CouponDictionary;
use Shop\Discount\Module\Dictionaries\DiscountDictionary;
use Shop\Product\Module\Dictionaries\ProductDictionary;

class OrderDictionary extends AbstractDictionary
{
    public const string TABLE = 'shop_orders';

    public const string TABLE_STATUS = 'shop_order_statuses';

    public const string TABLE_LOG = 'shop_order_logs';

    public const string MORPH_ALIAS = 'order';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_RELATION_ID = 'order_id';

    public const string FIELD_STATUS = ModelDictionary::FIELD_STATUS;

    // RELATIONSHIP

    public const string RELATIONSHIP_SELF = self::MORPH_ALIAS;

    public const string RELATIONSHIP_ORDER_CONTACT = OrderContactDictionary::RELATIONSHIP_SELF;

    public const string RELATIONSHIP_ORDER_PRODUCT_LIST = ProductDictionary::RELATIONSHIP_SELF_LIST;

    public const string RELATIONSHIP_ORDER_PRODUCT_LIST_WITH_PRODUCT =
        self::RELATIONSHIP_ORDER_PRODUCT_LIST.'.'.ProductDictionary::RELATIONSHIP_SELF;

    public const string RELATIONSHIP_ORDER_COUPON_LIST = OrderCouponDictionary::RELATIONSHIP_SELF_LIST;

    public const string RELATIONSHIP_ORDER_COUPON_LIST_WITH_COUPON =
        self::RELATIONSHIP_ORDER_COUPON_LIST.'.'.CouponDictionary::RELATIONSHIP_SELF;

    public const string RELATIONSHIP_ORDER_COUPON_LIST_WITH_PRODUCT_LIST =
        self::RELATIONSHIP_ORDER_COUPON_LIST.'.'.CouponDictionary::RELATIONSHIP_PRODUCT_LIST;

    public const string RELATIONSHIP_ORDER_DISCOUNT_LIST = OrderDiscountDictionary::RELATIONSHIP_SELF_LIST;

    public const string RELATIONSHIP_ORDER_DISCOUNT_LIST_WITH_DISCOUNT =
        self::RELATIONSHIP_ORDER_DISCOUNT_LIST.'.'.DiscountDictionary::RELATIONSHIP_SELF;

    public const string RELATIONSHIP_ORDER_DISCOUNT_LIST_WITH_PRODUCT_LIST =
        self::RELATIONSHIP_ORDER_COUPON_LIST.'.'.DiscountDictionary::RELATIONSHIP_PRODUCT_LIST;

    public const string RELATIONSHIP_ORDER_INVOICE_LIST = OrderInvoiceDictionary::RELATIONSHIP_SELF_LIST;

    public const string RELATIONSHIP_ORDER_INVOICE_LIST_WITH_ITEM_LIST =
        self::RELATIONSHIP_ORDER_INVOICE_LIST.'.'.InvoiceDictionary::RELATIONSHIP_ITEM_LIST;
}
