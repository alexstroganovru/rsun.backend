<?php

declare(strict_types=1);

namespace Project\Default\Module\Entities\Traits;

use Cache;
use Project\Default\Module\Dictionaries\ProjectDictionary;

trait Caching
{
    public function clearProjectCache(): bool
    {
        return Cache::forget($this->getProjectCacheKey());
    }

    protected function getProjectCacheKey(): string
    {
        return sprintf(ProjectDictionary::CACHE_PROJECT_PATTERN, $this->getKey());
    }
}
