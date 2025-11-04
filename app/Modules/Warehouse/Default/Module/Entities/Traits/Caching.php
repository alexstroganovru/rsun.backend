<?php

declare(strict_types=1);

namespace Warehouse\Default\Module\Entities\Traits;

use Cache;
use Warehouse\Default\Module\Dictionaries\WarehouseDictionary;

trait Caching
{
    public function clearWarehouseCache(): bool
    {
        return Cache::forget($this->getWarehouseCacheKey());
    }

    protected function getWarehouseCacheKey(): string
    {
        return sprintf(WarehouseDictionary::CACHE_WAREHOUSE_PATTERN, $this->getKey());
    }
}
