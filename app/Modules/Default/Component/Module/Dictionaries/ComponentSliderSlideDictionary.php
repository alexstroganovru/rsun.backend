<?php

declare(strict_types=1);

namespace Default\Component\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class ComponentSliderSlideDictionary extends AbstractDictionary
{
    public const string TABLE = 'default_component_slider_slides';

    public const string TABLE_STATUS = 'default_component_slider_slide_statuses';

    public const string MORPH_ALIAS = 'component_slider_slide';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_TITLE = ModelDictionary::FIELD_TITLE;

    public const string FIELD_TEXT = 'text';

    public const string FIELD_LINK = 'link';

    public const string FIELD_STATUS = ModelDictionary::FIELD_STATUS;
}
