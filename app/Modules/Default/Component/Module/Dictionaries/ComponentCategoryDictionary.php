<?php

declare(strict_types=1);

namespace Default\Component\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class ComponentCategoryDictionary extends AbstractDictionary
{
    public const string TABLE = 'default_component_categories';

    public const string TABLE_LOG = 'default_component_category_logs';

    public const string MORPH_ALIAS = 'component_category';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_TEMPLATE = 'template';

    public const string FIELD_PER_PAGE = 'per_page';
}
