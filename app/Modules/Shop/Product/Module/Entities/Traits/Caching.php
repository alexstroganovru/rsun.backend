<?php

declare(strict_types=1);

namespace Shop\Product\Module\Entities\Traits;

use Cache;
use Illuminate\Database\Eloquent\Collection;
use Shop\Brand\Module\Dictionaries\BrandDictionary;
use Shop\Brand\Module\Entities\Brand;
use Shop\Product\Module\Dictionaries\ProductDictionary;

trait Caching
{
    public function generateBrandCache(): ?Brand
    {
        return Cache::rememberForever(
            $this->getBrandCacheKey(),
            fn () => $this->getRelationValue(ProductDictionary::RELATIONSHIP_BRAND)
        );
    }

    public function getBrandCache(): ?Brand
    {
        return Cache::get($this->getBrandCacheKey());
    }

    public function clearBrandCache(): bool
    {
        return Cache::forget($this->getBrandCacheKey());
    }

    // ---

    public function generateFlagListCache(): Collection
    {
        return Cache::rememberForever(
            $this->getFlagListCacheKey(),
            fn () => $this->getRelationValue(ProductDictionary::RELATIONSHIP_FLAG_LIST)
        );
    }

    public function getFlagListCache()
    {
        return Cache::get($this->getFlagListCacheKey());
    }

    public function clearFlagListCache(): bool
    {
        return Cache::forget($this->getFlagListCacheKey());
    }

    // ---

    public function generateSpecificationListCache(): Collection
    {
        return Cache::rememberForever(
            $this->getSpecificationListCacheKey(),
            fn () => $this->getRelationValue(ProductDictionary::RELATIONSHIP_SPECIFICATION_LIST)
        );
    }

    public function getSpecificationListCache(): Collection
    {
        return Cache::get($this->getSpecificationListCacheKey());
    }

    public function clearSpecificationListCache(): bool
    {
        return Cache::forget($this->getSpecificationListCacheKey());
    }

    // ---

    protected function getBrandCacheKey(): string
    {
        return sprintf(BrandDictionary::CACHE_BRAND_PATTERN, $this->getBrandId());
    }

    protected function getFlagListCacheKey(): string
    {
        return sprintf(ProductDictionary::CACHE_PRODUCT_FLAG_LIST_PATTERN, $this->getKey());
    }

    protected function getSpecificationListCacheKey(): string
    {
        return sprintf(ProductDictionary::CACHE_PRODUCT_SPECIFICATION_LIST_PATTERN, $this->getKey());
    }
}
