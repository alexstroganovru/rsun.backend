<?php

declare(strict_types=1);

namespace Project\Menu\Module\Entities\Traits;

use Cache;
use Kalnoy\Nestedset\Collection;
use Project\Menu\Module\Dictionaries\ProjectMenuDictionary;

trait ProjectMenuCaching
{
    public function generateElementListCache(): Collection
    {
        return Cache::rememberForever(
            $this->getElementListCacheKey(),
            fn () => $this->getRelationValue(ProjectMenuDictionary::RELATIONSHIP_ELEMENT_LIST)
        );
    }

    public function getElementListCache(): Collection
    {
        return Cache::get($this->getElementListCacheKey());
    }

    public function clearElementListCache(): bool
    {
        return Cache::forget($this->getElementListCacheKey());
    }

    protected function getElementListCacheKey(): string
    {
        return sprintf(
            ProjectMenuDictionary::CACHE_PROJECT_MENU_ELEMENT_LIST_PATTERN,
            $this->getProjectId(),
            $this->getKey()
        );
    }
}
