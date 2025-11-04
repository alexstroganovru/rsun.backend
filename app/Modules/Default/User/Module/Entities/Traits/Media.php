<?php

declare(strict_types=1);

namespace Default\User\Module\Entities\Traits;

use Cache;
use Default\User\Module\Dictionaries\UserDictionary;
use Media\Default\Module\Entities\Traits\HasMedia;
use Media\Image\Module\Entities\ImageMedia;

trait Media
{
    use HasMedia;

    public function registerMediaCollections(): void
    {
        $this->registerAvatarCollection();
    }

    // IMAGE - AVATAR

    public function registerAvatarCollection(): void
    {
        $fileOriginal = UserDictionary::MEDIA_IMAGE_AVATAR_NOT_FOUND;
        $fileThumb = UserDictionary::MEDIA_IMAGE_AVATAR_THUMBS_NOT_FOUND;
        $fileNormalized = UserDictionary::MEDIA_IMAGE_AVATAR_NORMALIZED_NOT_FOUND;

        $this->addMediaCollection(UserDictionary::MEDIA_IMAGE_AVATAR_COLLECTION)
            ->acceptsMimeTypes(UserDictionary::MEDIA_IMAGE_AVATAR_MIME_TYPES)
            ->useFallbackUrl($fileOriginal)
            ->useFallbackUrl($fileNormalized, UserDictionary::MEDIA_IMAGE_AVATAR_NORMALIZED)
            ->useFallbackUrl($fileThumb, UserDictionary::MEDIA_IMAGE_AVATAR_THUMB)
            ->useFallbackPath(public_path($fileOriginal))
            ->useFallbackPath(
                public_path($fileNormalized),
                UserDictionary::MEDIA_IMAGE_AVATAR_NORMALIZED
            )
            ->useFallbackPath(public_path($fileThumb), UserDictionary::MEDIA_IMAGE_AVATAR_THUMB)
            ->singleFile()
            ->registerMediaConversions(function (): void {
                $this->addMediaConversion(UserDictionary::MEDIA_IMAGE_AVATAR_THUMB)
                    ->width(UserDictionary::MEDIA_IMAGE_AVATAR_THUMB_WIDTH)
                    ->height(UserDictionary::MEDIA_IMAGE_AVATAR_THUMB_HEIGHT)
                    ->quality(UserDictionary::MEDIA_IMAGE_AVATAR_THUMB_QUALITY);

                $this->addMediaConversion(UserDictionary::MEDIA_IMAGE_AVATAR_NORMALIZED)
                    ->width(UserDictionary::MEDIA_IMAGE_AVATAR_NORMALIZED_WIDTH)
                    ->height(UserDictionary::MEDIA_IMAGE_AVATAR_NORMALIZED_HEIGHT)
                    ->height(UserDictionary::MEDIA_IMAGE_AVATAR_NORMALIZED_QUALITY);
            });
    }

    public function getAvatarAttribute(): ?ImageMedia
    {
        return $this->generateAvatarCache();
    }

    public function getAvatarCache(): ?ImageMedia
    {
        return Cache::get($this->getAvatarCacheKey());
    }

    public function generateAvatarCache(): ?ImageMedia
    {
        return Cache::rememberForever(
            $this->getAvatarCacheKey(),
            fn () => $this->getFirstMedia(UserDictionary::MEDIA_IMAGE_AVATAR_COLLECTION)
        );
    }

    public function clearAvatarCache(): bool
    {
        return Cache::forget($this->getAvatarCacheKey());
    }

    protected function getAvatarCacheKey(): string
    {
        return sprintf(UserDictionary::CACHE_IMAGE_AVATAR_PATTERN, $this->getKey());
    }
}
