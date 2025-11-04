<?php

declare(strict_types=1);

namespace Project\Menu\Module\Entities\Traits;

use App\Models\AbstractModel;
use Cache;
use Default\Url\Module\Dictionaries\UrlDictionary;

trait ProjectMenuElementCaching
{
    public function generateUrlCache(): ?AbstractModel
    {
        return Cache::rememberForever(
            $this->getUrlCacheKey(),
            fn () => $this->getRelationValue(UrlDictionary::RELATIONSHIP_URL)
        );
    }

    public function getUrlCache(): ?string
    {
        return Cache::get($this->getUrlCacheKey());
    }

    public function clearUrlCache(): bool
    {
        return Cache::forget($this->getUrlCacheKey());
    }

    protected function getUrlCacheKey(): string
    {
        return sprintf(UrlDictionary::CACHE_ENDPOINT_PATTERN, $this->model_type, $this->model_id);
    }
}
