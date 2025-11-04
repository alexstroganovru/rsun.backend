<?php

declare(strict_types=1);

namespace Default\Component\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class ComponentSliderDictionary extends AbstractDictionary
{
    public const string TABLE = 'default_component_sliders';

    public const string TABLE_LOG = 'default_component_slider_logs';

    public const string MORPH_ALIAS = 'component_slider';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_RELATION_ID = 'component_slider_id';

    public const string FIELD_TEMPLATE = 'template';

    // RELATIONSHIP

    public const string RELATIONSHIP_SLIDE_LIST = 'slideList';
}
