<?php

declare(strict_types=1);

namespace Shop\Product\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class ProductSpecificationValueDictionary extends AbstractDictionary
{
    public const string TABLE = 'shop_product_specification_value';

    public const string MORPH_ALIAS = 'product_specification_value';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_VALUE = 'value';

    // RELATIONSHIP

    public const string RELATIONSHIP_SPECIFICATION = 'specification';
}
