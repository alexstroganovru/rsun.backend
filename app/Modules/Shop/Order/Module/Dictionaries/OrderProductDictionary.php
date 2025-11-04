<?php

declare(strict_types=1);

namespace Shop\Order\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class OrderProductDictionary extends AbstractDictionary
{
    public const string TABLE = 'shop_order_products';

    public const string MORPH_ALIAS = 'order_product';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_RELATION_ID = 'order_product_id';

    public const string FIELD_TITLE = ModelDictionary::FIELD_TITLE;

    public const string FIELD_ANNOTATION = 'annotation';

    public const string FIELD_BASE_PRICE = 'base_price';

    public const string FIELD_PRICE = ModelDictionary::FIELD_PRICE;

    public const string FIELD_CURRENCY = ModelDictionary::FIELD_CURRENCY;

    public const string FIELD_QUANTITY = 'quantity';

    // RELATIONSHIP

    public const string RELATIONSHIP_SELF_LIST = 'productList';
}
