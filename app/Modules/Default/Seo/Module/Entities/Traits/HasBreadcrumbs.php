<?php

declare(strict_types=1);

namespace Default\Seo\Module\Entities\Traits;

use Cache;
use Default\Seo\Module\Dictionaries\BreadcrumbDictionary;
use Kalnoy\Nestedset\AncestorsRelation;
use Kalnoy\Nestedset\Collection;

trait HasBreadcrumbs
{
    public function breadcrumbs(): AncestorsRelation
    {
        return $this->ancestors()->defaultOrder();
    }

    public function getBreadcrumbsAttribute(): ?Collection
    {
        $breadcrumbs = $this->generateBreadcrumbsCache();

        $this->setRelation(BreadcrumbDictionary::RELATIONSHIPS_BREADCRUMBS, $breadcrumbs);

        return $breadcrumbs;
    }

    public function generateBreadcrumbsCache(): ?Collection
    {
        return Cache::rememberForever(
            $this->getBreadcrumbsCacheKey(),
            fn () => $this->getRelationValue(BreadcrumbDictionary::RELATIONSHIPS_BREADCRUMBS)
        );
    }

    public function getBreadcrumbsCache(): bool
    {
        return Cache::get($this->getBreadcrumbsCacheKey());
    }

    public function clearBreadcrumbsCache(): bool
    {
        return Cache::forget($this->getBreadcrumbsCacheKey());
    }

    protected function getBreadcrumbsCacheKey(): string
    {
        return sprintf(BreadcrumbDictionary::CACHE_BREADCRUMBS_PATTERN, $this->getMorphClass(), $this->getKey());
    }
}
