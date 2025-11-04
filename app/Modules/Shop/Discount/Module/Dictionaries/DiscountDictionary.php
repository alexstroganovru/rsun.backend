<?php

declare(strict_types=1);

namespace Shop\Discount\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;
use Shop\Product\Module\Dictionaries\ProductDictionary;

class DiscountDictionary extends AbstractDictionary
{
    public const string TABLE = 'shop_discounts';

    public const string TABLE_STATUS = 'shop_discount_statuses';

    public const string TABLE_LOG = 'shop_discount_logs';

    public const string MORPH_ALIAS = 'discount';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_RELATION_ID = 'discount_id';

    public const string FIELD_TYPE = 'type';

    public const string FIELD_TITLE = ModelDictionary::FIELD_TITLE;

    public const string FIELD_ANNOTATION = 'annotation';

    public const string FIELD_VALUE = 'value';

    public const string FIELD_LIMIT = 'limit';

    public const string FIELD_IS_MULTI = 'is_multi';

    public const string FIELD_STATUS = ModelDictionary::FIELD_STATUS;

    public const string FIELD_START_AT = 'start_at';

    public const string FIELD_END_AT = 'end_at';

    public const string FIELD_APPENDS_IS_EXPIRED = 'is_expired';

    public const string FIELD_APPENDS_IS_NOT_STARTED = 'is_not_started';

    // RELATIONSHIP

    public const string RELATIONSHIP_SELF = self::MORPH_ALIAS;

    public const string RELATIONSHIP_PRODUCT_LIST = ProductDictionary::RELATIONSHIP_SELF_LIST;

    public const string RELATIONSHIP_DISCOUNT_RULE_LIST = 'ruleList';

    // CACHE

    public const string CACHE_DISCOUNT_PATTERN = 'discount-%s';
}
