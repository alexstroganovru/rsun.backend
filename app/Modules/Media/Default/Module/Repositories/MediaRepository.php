<?php

declare(strict_types=1);

namespace Media\Default\Module\Repositories;

use Illuminate\Support\Collection;
use Media\Default\Module\Entities\Contracts\HasMedia;
use Media\Default\Module\Entities\Media;
use Media\Default\Module\Exceptions\Entity\MediaGalleryNotFound;
use Media\Default\Module\Exceptions\Entity\MediaNotDeleted;
use Media\Default\Module\Exceptions\Entity\MediaNotFound;
use Media\Default\Module\Repositories\Contracts\MediaRepositoryContract;
use Spatie\MediaLibrary\MediaCollections\Exceptions\MediaCannotBeDeleted;
use Spatie\MediaLibrary\MediaCollections\Models\Media as BaseMedia;

final readonly class MediaRepository extends AbstractRepository implements MediaRepositoryContract
{
    public function existsById(HasMedia $model, string $id): bool
    {
        return $model->media()->whereKey($id)->exists();
    }

    public function existsBySlug(HasMedia $model, string $slug): bool
    {
        return $model->hasMedia($slug);
    }

    public function findById(HasMedia $model, string $id): Media
    {
        /** @var BaseMedia $media */
        $media = $model->media()->whereKey($id)->first();

        $media === null && throw new MediaNotFound();

        return new Media($media->toArray());
    }

    public function findBySlug(HasMedia $model, string $slug): Media
    {
        /** @var BaseMedia $media */
        $media = $model->getFirstMedia($slug) ?? throw new MediaNotFound();

        return new Media($media->toArray());
    }

    public function deleteById(HasMedia $model, int|string $id): void
    {
        try {
            $model->deleteMedia($id);
        } catch (MediaCannotBeDeleted $e) {
            throw new MediaNotDeleted($e->getMessage(), previous: $e);
        }
    }

    public function deleteBySlug(HasMedia $model, string $slug): void
    {
        $this->deleteById($model, $this->findBySlug($model, $slug)->getKey());
    }

    public function findGalleryBySlug(HasMedia $model, string $slug): Collection
    {
        /** @var Collection<BaseMedia> $gallery */
        $gallery = $model->getMedia($slug);

        $gallery->isEmpty() && throw new MediaGalleryNotFound();

        return $gallery->map(static fn (BaseMedia $image) => new Media($image->toArray()));
    }

    public function clearGalleryBySlug(HasMedia $media, string $slug): void
    {
        $media->clearMediaCollection($slug);
    }
}
