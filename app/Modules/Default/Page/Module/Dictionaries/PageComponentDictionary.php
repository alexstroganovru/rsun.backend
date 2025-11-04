<?php

declare(strict_types=1);

namespace Default\Page\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class PageComponentDictionary extends AbstractDictionary
{
    public const string TABLE = 'default_page_components';

    public const string TABLE_STATUS = 'default_page_component_statuses';

    public const string TABLE_LOG = 'default_page_component_logs';

    public const string MORPH_ALIAS = 'page_component';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_PARENT_ID = ModelDictionary::FIELD_PARENT_ID;

    public const string FIELD_RELATION_ID = 'page_component_id';

    public const string FIELD_MIRROR_ID = 'default_id';

    public const string FIELD_TYPE = 'type';

    public const string FIELD_TITLE = ModelDictionary::FIELD_TITLE;

    public const string FIELD_ANNOTATION = 'annotation';

    public const string FIELD_STATIC = 'static';

    public const string FIELD_PROTECTED = 'protected';

    public const string FIELD_APPENDS_IS_MIRROR = 'is_mirror';

    public const string FIELD_APPENDS_COMPONENT = 'component';

    public const string FIELD_STATUS = ModelDictionary::FIELD_STATUS;

    // RELATIONSHIP

    public const string RELATIONSHIP_DEFAULT = 'default';

    // CACHE

    public const string CACHE_DEFAULT_PATTERN = '%s-%s-default';

    public const string CACHE_COMPONENT_PATTERN = '%s-%s-component';
}
