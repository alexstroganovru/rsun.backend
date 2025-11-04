<?php

declare(strict_types=1);

namespace Default\Url\Module\Entities\Traits;

use App\Dictionaries\ModelDictionary;
use Cache;
use Default\Url\Module\Dictionaries\UrlDictionary;
use Default\Url\Module\Entities\Url;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

trait HasUrl
{
    public function initializeHasUrl(): void
    {
        $this->with[] = UrlDictionary::RELATIONSHIP_URL;
        $this->appends[] = UrlDictionary::FIELD_APPENDS_ENDPOINT;
    }

    public function url(): MorphOne
    {
        return $this->morphOne(Url::class, ModelDictionary::FIELD_MORPH);
    }

    public function getUrlAttribute(): ?Model
    {
        $url = $this->generateUrlCache();

        $this->setRelation(UrlDictionary::RELATIONSHIP_URL, $url);

        return $url;
    }

    public function getEndpointAttribute(): ?string
    {
        return $this->url?->getPath();
    }

    public function generateUrlCache(): ?Model
    {
        return Cache::rememberForever(
            $this->getUrlCacheKey(),
            fn () => $this->getRelationValue(UrlDictionary::RELATIONSHIP_URL)
        );
    }

    public function getUrlCache(): bool
    {
        return Cache::get($this->getUrlCacheKey());
    }

    public function clearUrlCache(): bool
    {
        return Cache::forget($this->getUrlCacheKey());
    }

    protected function getUrlCacheKey(): string
    {
        return sprintf(UrlDictionary::CACHE_ENDPOINT_PATTERN, $this->getMorphClass(), $this->getKey());
    }
}
