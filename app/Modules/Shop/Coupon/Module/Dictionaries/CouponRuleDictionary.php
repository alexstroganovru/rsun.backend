<?php

declare(strict_types=1);

namespace Shop\Coupon\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class CouponRuleDictionary extends AbstractDictionary
{
    public const string TABLE = 'shop_coupon_rules';

    public const string MORPH_ALIAS = 'coupon_rule';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_TYPE = 'type';

    public const string FIELD_SUBTYPE = 'subtype';

    public const string FIELD_VALUE = 'value';

    // CACHE

    public const string CACHE_COUPON_RULES_PATTERN = 'coupon-%s-rules';
}
