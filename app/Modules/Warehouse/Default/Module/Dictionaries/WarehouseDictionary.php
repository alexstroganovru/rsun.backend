<?php

declare(strict_types=1);

namespace Warehouse\Default\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class WarehouseDictionary extends AbstractDictionary
{
    public const string TABLE = 'warehouses';

    public const string TABLE_STATUS = 'warehouse_statuses';

    public const string TABLE_LOG = 'warehouse_logs';

    public const string MORPH_ALIAS = 'warehouse';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_RELATION_ID = 'warehouse_id';

    public const string FIELD_TITLE = ModelDictionary::FIELD_TITLE;

    public const string FIELD_STATUS = ModelDictionary::FIELD_STATUS;

    // RELATIONSHIP

    public const string RELATIONSHIP_SELF = self::MORPH_ALIAS;

    // CACHE

    public const string CACHE_WAREHOUSE_PATTERN = 'warehouse-%s';
}
