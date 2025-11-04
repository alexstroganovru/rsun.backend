<?php

declare(strict_types=1);

namespace Shop\Product\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class ProductFlagDictionary extends AbstractDictionary
{
    public const string TABLE = 'shop_product_flags';

    public const string TABLE_LOG = 'shop_product_flag_logs';

    public const string MORPH_ALIAS = 'product_flag';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_PARENT_ID = ModelDictionary::FIELD_PARENT_ID;

    public const string FIELD_RELATION_ID = 'flag_id';

    public const string FIELD_TITLE = ModelDictionary::FIELD_TITLE;

    public const string FIELD_BG_COLOR = 'bg_color';

    public const string FIELD_COLOR = 'color';

    public const string FIELD_COLOR_DEFAULT = '#ffffff';

    // RELATIONSHIP

    public const string RELATIONSHIP_SELF_LIST = 'flagList';
}
