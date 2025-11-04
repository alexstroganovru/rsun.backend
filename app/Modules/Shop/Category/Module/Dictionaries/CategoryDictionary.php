<?php

declare(strict_types=1);

namespace Shop\Category\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;
use Shop\Product\Module\Dictionaries\ProductDictionary;

class CategoryDictionary extends AbstractDictionary
{
    public const string TABLE = 'shop_categories';

    public const string TABLE_STATUS = 'shop_category_statuses';

    public const string TABLE_LOG = 'shop_category_logs';

    public const string TABLE_MANY_SPECIFICATIONS = 'shop_category_many_specifications';

    public const string MORPH_ALIAS = 'category';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_PARENT_ID = ModelDictionary::FIELD_PARENT_ID;

    public const string FIELD_RELATION_ID = 'category_id';

    public const string FIELD_TITLE = ModelDictionary::FIELD_TITLE;

    public const string FIELD_SLUG = ModelDictionary::FIELD_SLUG;

    public const string FIELD_ANNOTATION = 'annotation';

    public const string FIELD_DESCRIPTION = 'description';

    public const string FIELD_TEMP_DESCRIPTION_FILE = 'temp_file_description';

    public const string FIELD_STATUS = ModelDictionary::FIELD_STATUS;

    // RELATIONSHIP

    public const string RELATIONSHIP_SELF = self::MORPH_ALIAS;

    public const string RELATIONSHIP_SELF_LIST = 'categoryList';

    public const string RELATIONSHIP_PRODUCT_LIST = ProductDictionary::RELATIONSHIP_SELF_LIST;

    // CACHE

    public const string CACHE_CATEGORY_PATTERN = 'category-%s';
}
