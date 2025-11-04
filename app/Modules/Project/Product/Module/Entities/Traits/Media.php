<?php

declare(strict_types=1);

namespace Project\Product\Module\Entities\Traits;

use Cache;
use Media\Default\Module\Entities\Traits\HasMedia;
use Media\Image\Module\Entities\ImageMedia;
use Project\Product\Module\Dictionaries\ProjectProductDictionary;

trait Media
{
    use HasMedia;

    public function registerMediaCollections(): void
    {
        $this->registerImagePreviewCollection();

        $this->registerGalleryDefaultCollection();
    }

    // IMAGE - PREVIEW

    public function registerImagePreviewCollection(): void
    {
        $fileOriginal = ProjectProductDictionary::MEDIA_IMAGE_PREVIEW_NOT_FOUND;
        $fileNormalized = ProjectProductDictionary::MEDIA_IMAGE_PREVIEW_NORMALIZED_NOT_FOUND;

        $this->addMediaCollection(ProjectProductDictionary::MEDIA_IMAGE_PREVIEW_COLLECTION)
            ->acceptsMimeTypes(ProjectProductDictionary::MEDIA_IMAGE_PREVIEW_MIME_TYPES)
            ->useFallbackUrl($fileOriginal)
            ->useFallbackUrl($fileNormalized, ProjectProductDictionary::MEDIA_IMAGE_PREVIEW_NORMALIZED)
            ->useFallbackPath(public_path($fileOriginal))
            ->useFallbackPath(
                public_path($fileNormalized),
                ProjectProductDictionary::MEDIA_IMAGE_PREVIEW_NORMALIZED
            )
            ->singleFile()
            ->registerMediaConversions(function (): void {
                $this->addMediaConversion(ProjectProductDictionary::MEDIA_IMAGE_PREVIEW_NORMALIZED)
                    ->width(ProjectProductDictionary::MEDIA_IMAGE_PREVIEW_NORMALIZED_WIDTH)
                    ->height(ProjectProductDictionary::MEDIA_IMAGE_PREVIEW_NORMALIZED_HEIGHT)
                    ->quality(ProjectProductDictionary::MEDIA_IMAGE_PREVIEW_NORMALIZED_QUALITY)
                    ->withResponsiveImages();
            });
    }

    public function getImagePreviewAttribute(): ?ImageMedia
    {
        return $this->generateImagePreviewCache();
    }

    public function getImagePreviewCache(): ?ImageMedia
    {
        return Cache::get($this->getImagePreviewCacheKey());
    }

    public function generateImagePreviewCache(): ?ImageMedia
    {
        return Cache::rememberForever(
            $this->getImagePreviewCacheKey(),
            fn () => $this->getFirstMedia(ProjectProductDictionary::MEDIA_IMAGE_PREVIEW_COLLECTION)
        );
    }

    public function clearImagePreviewCache(): bool
    {
        return Cache::forget($this->getImagePreviewCacheKey());
    }

    // IMAGE GALLERY - DEFAULT

    public function registerGalleryDefaultCollection(): void
    {
        $fileOriginal = ProjectProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_NOT_FOUND;
        $fileNormalized = ProjectProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_NORMALIZED_NOT_FOUND;

        $this->addMediaCollection(ProjectProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_COLLECTION)
            ->acceptsMimeTypes(ProjectProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_MIME_TYPES)
            ->useFallbackUrl($fileOriginal)
            ->useFallbackUrl($fileNormalized, ProjectProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_NORMALIZED)
            ->useFallbackPath(public_path($fileOriginal))
            ->useFallbackPath(
                public_path($fileNormalized),
                ProjectProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_NORMALIZED
            )
            ->registerMediaConversions(function (): void {
                $this->addMediaConversion(ProjectProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_NORMALIZED)
                    ->width(ProjectProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_NORMALIZED_WIDTH)
                    ->height(ProjectProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_NORMALIZED_HEIGHT)
                    ->quality(ProjectProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_NORMALIZED_QUALITY)
                    ->withResponsiveImages();
            });
    }

    public function getImageGalleryDefaultAttribute(): ?ImageMedia
    {
        return $this->generateImageGalleryDefaultCache();
    }

    public function getImageGalleryDefaultCache(): ?ImageMedia
    {
        return Cache::get($this->getImageGalleryDefaultCacheKey());
    }

    public function generateImageGalleryDefaultCache(): ?ImageMedia
    {
        return Cache::rememberForever(
            $this->getImageGalleryDefaultCacheKey(),
            fn () => $this->getFirstMedia(ProjectProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_COLLECTION)
        );
    }

    public function clearImageGalleryDefaultCache(): bool
    {
        return Cache::forget($this->getImageGalleryDefaultCacheKey());
    }

    // ---

    protected function getImagePreviewCacheKey(): string
    {
        return sprintf(ProjectProductDictionary::CACHE_IMAGE_PREVIEW_PATTERN, $this->getKey());
    }

    protected function getImageGalleryDefaultCacheKey(): string
    {
        return sprintf(ProjectProductDictionary::CACHE_IMAGE_GALLERY_DEFAULT_PATTERN, $this->getKey());
    }
}
