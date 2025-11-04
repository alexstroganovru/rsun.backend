<?php

declare(strict_types=1);

namespace Shop\Order\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class OrderDiscountDictionary extends AbstractDictionary
{
    public const string TABLE = 'shop_order_discounts';

    public const string MORPH_ALIAS = 'order_discount';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_RELATION_ID = 'order_discount_id';

    public const string FIELD_TITLE = ModelDictionary::FIELD_TITLE;

    public const string FIELD_APPLIED_VALUE = 'applied_value';

    public const string FIELD_APPENDS_AMOUNT_APPLIED_VALUE = 'amount_applied_value';

    // RELATIONSHIP

    public const string RELATIONSHIP_SELF_LIST = 'discountList';

    public const string RELATIONSHIP_PRODUCT_LIST = OrderProductDictionary::RELATIONSHIP_SELF_LIST;
}
