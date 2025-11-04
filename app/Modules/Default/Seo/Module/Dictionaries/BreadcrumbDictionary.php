<?php

declare(strict_types=1);

namespace Default\Seo\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;

class BreadcrumbDictionary extends AbstractDictionary
{
    // RELATIONSHIP

    public const string RELATIONSHIPS_BREADCRUMBS = 'breadcrumbs';

    // CACHE

    public const string CACHE_BREADCRUMBS_PATTERN = '%s-%s-breadcrumbs';
}
