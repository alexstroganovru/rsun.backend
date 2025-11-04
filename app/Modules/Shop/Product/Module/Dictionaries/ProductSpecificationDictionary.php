<?php

declare(strict_types=1);

namespace Shop\Product\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class ProductSpecificationDictionary extends AbstractDictionary
{
    public const string TABLE = 'shop_product_specifications';

    public const string TABLE_STATUS = 'shop_product_specification_statuses';

    public const string TABLE_LOG = 'shop_product_specification_logs';

    public const string MORPH_ALIAS = 'product_specification';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_RELATION_ID = 'product_specification_id';

    public const string FIELD_TITLE = ModelDictionary::FIELD_TITLE;

    public const string FIELD_STATUS = ModelDictionary::FIELD_STATUS;

    // RELATIONSHIP

    public const string RELATIONSHIP_SELF_LIST = 'specificationList';
}
