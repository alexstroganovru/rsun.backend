<?php

declare(strict_types=1);

namespace Default\Component\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class ComponentSubpageDictionary extends AbstractDictionary
{
    public const string TABLE = 'default_component_subpage';

    public const string TABLE_LOG = 'default_component_subpage_logs';

    public const string MORPH_ALIAS = 'component_subpage';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_TEMPLATE = 'template';
}
