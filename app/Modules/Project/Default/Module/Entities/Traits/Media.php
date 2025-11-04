<?php

declare(strict_types=1);

namespace Project\Default\Module\Entities\Traits;

use Cache;
use Media\Default\Module\Entities\Traits\HasMedia;
use Media\Image\Module\Entities\ImageMedia;
use Project\Default\Module\Dictionaries\ProjectDictionary;

trait Media
{
    use HasMedia;

    public function registerMediaCollections(): void
    {
        $this->registerLogoCollection();
    }

    // IMAGE - LOGO

    public function registerLogoCollection(): void
    {
        $fileOriginal = ProjectDictionary::MEDIA_IMAGE_LOGO_NOT_FOUND;
        $fileNormalized = ProjectDictionary::MEDIA_IMAGE_LOGO_NORMALIZED_NOT_FOUND;

        $this->addMediaCollection(ProjectDictionary::MEDIA_IMAGE_LOGO_COLLECTION)
            ->acceptsMimeTypes(ProjectDictionary::MEDIA_IMAGE_LOGO_MIME_TYPES)
            ->useFallbackUrl($fileOriginal)
            ->useFallbackUrl($fileNormalized, ProjectDictionary::MEDIA_IMAGE_LOGO_NORMALIZED)
            ->useFallbackPath(public_path($fileOriginal))
            ->useFallbackPath(
                public_path($fileNormalized),
                ProjectDictionary::MEDIA_IMAGE_LOGO_NORMALIZED
            )
            ->singleFile()
            ->registerMediaConversions(function (): void {
                $this->addMediaConversion(ProjectDictionary::MEDIA_IMAGE_LOGO_NORMALIZED)
                    ->height(ProjectDictionary::MEDIA_IMAGE_LOGO_NORMALIZED_QUALITY);
            });
    }

    public function getLogoAttribute(): ?ImageMedia
    {
        return $this->generateLogoCache();
    }

    public function getLogoCache(): ?ImageMedia
    {
        return Cache::get($this->getLogoCacheKey());
    }

    public function generateLogoCache(): ?ImageMedia
    {
        return Cache::rememberForever(
            $this->getLogoCacheKey(),
            fn () => $this->getFirstMedia(ProjectDictionary::MEDIA_IMAGE_LOGO_COLLECTION)
        );
    }

    public function clearLogoCache(): bool
    {
        return Cache::forget($this->getLogoCacheKey());
    }

    protected function getLogoCacheKey(): string
    {
        return sprintf(ProjectDictionary::CACHE_IMAGE_LOGO_PATTERN, $this->getKey());
    }
}
