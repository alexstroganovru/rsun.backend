<?php

declare(strict_types=1);

namespace Media\Default\Module\Repositories\Contracts;

use Illuminate\Support\Collection;
use Media\Default\Module\Entities\Contracts\HasMedia;
use Media\Default\Module\Entities\Media;

interface MediaRepositoryContract
{
    public function existsById(HasMedia $model, string $id): bool;

    public function existsBySlug(HasMedia $model, string $slug): bool;

    public function findById(HasMedia $model, string $id): Media;

    public function findBySlug(HasMedia $model, string $slug): Media;

    public function deleteById(HasMedia $model, string $id): void;

    public function deleteBySlug(HasMedia $model, string $slug): void;

    public function findGalleryBySlug(HasMedia $model, string $slug): Collection;

    public function clearGalleryBySlug(HasMedia $media, string $slug): void;
}
