<?php

declare(strict_types=1);

namespace Shop\Order\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class OrderDiscountProductDictionary extends AbstractDictionary
{
    public const string TABLE = 'shop_order_discount_products';

    public const string MORPH_ALIAS = 'order_discount_product';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_APPLIED_VALUE = 'applied_value';
}
