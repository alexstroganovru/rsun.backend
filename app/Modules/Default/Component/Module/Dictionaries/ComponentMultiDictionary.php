<?php

declare(strict_types=1);

namespace Default\Component\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class ComponentMultiDictionary extends AbstractDictionary
{
    public const string TABLE = 'default_component_multi';

    public const string TABLE_LOG = 'default_component_multi_logs';

    public const string MORPH_ALIAS = 'component_multi';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_TEMPLATE = 'template';
}
