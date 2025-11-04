<?php

declare(strict_types=1);

namespace Warehouse\Product\Module\Entities\Traits;

use Cache;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;
use Warehouse\Product\Module\Dictionaries\WarehouseProductDictionary;

trait Caching
{
    public function generateProductCache(): ?Product
    {
        return Cache::rememberForever(
            $this->getProductCacheKey(),
            fn () => $this->getRelationValue(WarehouseProductDictionary::RELATIONSHIP_PRODUCT)
        );
    }

    public function getProductCache(): ?Product
    {
        return Cache::get($this->getProductCacheKey());
    }

    public function clearProductCache(): bool
    {
        return Cache::forget($this->getProductCacheKey());
    }

    protected function getProductCacheKey(): string
    {
        return sprintf(ProductDictionary::CACHE_PRODUCT_PATTERN, $this->getProductId());
    }
}
