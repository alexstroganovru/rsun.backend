<?php

declare(strict_types=1);

namespace Warehouse\Product\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;
use Shop\Product\Module\Dictionaries\ProductDictionary;

class WarehouseProductDictionary extends AbstractDictionary
{
    public const string TABLE = 'warehouse_products';

    public const string TABLE_STATUS = 'warehouse_product_statuses';

    public const string TABLE_LOG = 'warehouse_product_logs';

    public const string MORPH_ALIAS = 'warehouse_product';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_PARENT_ID = ModelDictionary::FIELD_PARENT_ID;

    public const string FIELD_RELATION_ID = 'warehouse_product_id';

    public const string FIELD_IDENTIFIER = 'identifier';

    public const string FIELD_TITLE = ProductDictionary::FIELD_TITLE;

    public const string FIELD_PRICE = ModelDictionary::FIELD_PRICE;

    public const string FIELD_CURRENCY = ModelDictionary::FIELD_CURRENCY;

    public const string FIELD_QUANTITY = 'quantity';

    public const string FIELD_STATUS = ModelDictionary::FIELD_STATUS;

    public const string FIELD_APPENDS_PRODUCT = self::RELATIONSHIP_PRODUCT;

    // RELATIONSHIP

    public const string RELATIONSHIP_PRODUCT = ProductDictionary::RELATIONSHIP_SELF;
}
