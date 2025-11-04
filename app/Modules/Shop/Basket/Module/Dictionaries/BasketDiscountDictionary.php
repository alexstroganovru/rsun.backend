<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class BasketDiscountDictionary extends AbstractDictionary
{
    public const string TABLE = 'shop_basket_discounts';

    public const string MORPH_ALIAS = 'basket_discount';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_TITLE = ModelDictionary::FIELD_TITLE;

    public const string FIELD_APPLIED_VALUE = 'applied_value';

    // RELATIONSHIP

    public const string RELATIONSHIP_SELF_LIST = 'discountList';
}
