<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class BasketProductDictionary extends AbstractDictionary
{
    public const string TABLE = 'shop_basket_products';

    public const string MORPH_ALIAS = 'basket_product';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_TITLE = ModelDictionary::FIELD_TITLE;

    public const string FIELD_ANNOTATION = 'annotation';

    public const string FIELD_PRICE = ModelDictionary::FIELD_PRICE;

    public const string FIELD_CURRENCY = ModelDictionary::FIELD_CURRENCY;

    public const string FIELD_QUANTITY = 'quantity';

    // RELATIONSHIP

    public const string RELATIONSHIP_SELF_LIST = 'productList';
}
