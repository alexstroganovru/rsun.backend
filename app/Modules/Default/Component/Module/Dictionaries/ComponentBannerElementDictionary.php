<?php

declare(strict_types=1);

namespace Default\Component\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class ComponentBannerElementDictionary extends AbstractDictionary
{
    public const string TABLE = 'default_component_banner_elements';

    public const string TABLE_STATUS = 'default_component_banner_element_statuses';

    public const string MORPH_ALIAS = 'component_banner_element';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_TITLE = ModelDictionary::FIELD_TITLE;

    public const string FIELD_LINK = 'link';

    public const string FIELD_STATUS = ModelDictionary::FIELD_STATUS;
}
