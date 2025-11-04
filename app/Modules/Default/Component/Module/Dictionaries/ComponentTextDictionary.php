<?php

declare(strict_types=1);

namespace Default\Component\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class ComponentTextDictionary extends AbstractDictionary
{
    public const string TABLE = 'default_component_text';

    public const string TABLE_LOG = 'default_component_text_logs';

    public const string MORPH_ALIAS = 'component_text';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_TEMPLATE = 'template';

    public const string FIELD_TITLE = ModelDictionary::FIELD_TITLE;

    public const string FIELD_TEXT = 'text';
}
