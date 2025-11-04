<?php

declare(strict_types=1);

namespace Default\Seo\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class SeoDictionary extends AbstractDictionary
{
    public const string TABLE = 'default_seo';

    public const string TABLE_LOG = 'default_seo_logs';

    public const string MORPH_ALIAS = 'seo';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_RELATION_ID = 'seo_id';

    public const string FIELD_TITLE = ModelDictionary::FIELD_TITLE;

    public const string FIELD_DESCRIPTION = 'description';

    public const string FIELD_KEYWORDS = 'keywords';

    // RELATIONSHIP

    public const string RELATIONSHIP_SEO = self::MORPH_ALIAS;

    // CACHE

    public const string CACHE_SEO_PATTERN = '%s-%s-seo';
}
