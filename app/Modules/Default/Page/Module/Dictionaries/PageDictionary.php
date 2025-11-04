<?php

declare(strict_types=1);

namespace Default\Page\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class PageDictionary extends AbstractDictionary
{
    public const string TABLE = 'default_pages';

    public const string TABLE_STATUS = 'default_page_statuses';

    public const string TABLE_LOG = 'default_page_logs';

    public const string MORPH_ALIAS = 'page';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_PARENT_ID = ModelDictionary::FIELD_PARENT_ID;

    public const string FIELD_RELATION_ID = 'page_id';

    public const string FIELD_TITLE = ModelDictionary::FIELD_TITLE;

    public const string FIELD_ANNOTATION = 'annotation';

    public const string FIELD_STATUS = ModelDictionary::FIELD_STATUS;

    // RELATIONSHIP

    public const string RELATIONSHIP_SELF = self::MORPH_ALIAS;

    // CACHE

    public const string CACHE_PAGE_PATTERN = '%s-%s-page';

    // OTHER

    public const string STOP_EXTENSION = '.html';
}
