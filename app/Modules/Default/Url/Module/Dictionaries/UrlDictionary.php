<?php

declare(strict_types=1);

namespace Default\Url\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class UrlDictionary extends AbstractDictionary
{
    public const string TABLE = 'default_urls';

    public const string MORPH_ALIAS = 'url';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_SLUG = 'slug';

    public const string FIELD_PATH = 'path';

    public const string FIELD_PARENT_ID = ModelDictionary::FIELD_PARENT_ID;

    public const string FIELD_APPENDS_ENDPOINT = 'endpoint';

    // RELATIONSHIP

    public const string RELATIONSHIP_URL = self::MORPH_ALIAS;

    // CACHE

    public const string CACHE_ENDPOINT_PATTERN = '%s-%s-endpoint';
}
