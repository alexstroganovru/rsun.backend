<?php

declare(strict_types=1);

namespace Shop\Discount\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class DiscountRuleDictionary extends AbstractDictionary
{
    public const string TABLE = 'shop_discount_rules';

    public const string MORPH_ALIAS = 'discount_rule';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_TYPE = 'type';

    public const string FIELD_SUBTYPE = 'subtype';

    public const string FIELD_VALUE = 'value';

    // CACHE

    public const string CACHE_DISCOUNT_RULES_PATTERN = 'discount-%s-rules';
}
