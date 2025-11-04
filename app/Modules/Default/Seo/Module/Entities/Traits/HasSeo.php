<?php

declare(strict_types=1);

namespace Default\Seo\Module\Entities\Traits;

use App\Dictionaries\ModelDictionary;
use Cache;
use Default\Seo\Module\Dictionaries\SeoDictionary;
use Default\Seo\Module\Entities\Seo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

/**
 * @property Seo|null $seo
 */
trait HasSeo
{
    public function seo(): MorphOne
    {
        return $this->seoList()->one();
    }

    public function seoList(): MorphMany
    {
        return $this->morphMany(Seo::class, ModelDictionary::FIELD_MORPH)->latest();
    }

    public function getSeoAttribute(): ?Model
    {
        $seo = $this->generateSeoCache();

        $this->setRelation(SeoDictionary::RELATIONSHIP_SEO, $seo);

        return $seo;
    }

    public function generateSeoCache(): ?Model
    {
        return Cache::rememberForever(
            $this->getSeoCacheKey(),
            fn () => $this->getRelationValue(SeoDictionary::RELATIONSHIP_SEO)
        );
    }

    public function getSeoCache(): bool
    {
        return Cache::get($this->getSeoCacheKey());
    }

    public function clearSeoCache(): bool
    {
        return Cache::forget($this->getSeoCacheKey());
    }

    protected function getSeoCacheKey(): string
    {
        return sprintf(SeoDictionary::CACHE_SEO_PATTERN, $this->getMorphClass(), $this->getKey());
    }
}
