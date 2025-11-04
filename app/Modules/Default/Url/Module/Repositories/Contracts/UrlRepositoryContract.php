<?php

declare(strict_types=1);

namespace Default\Url\Module\Repositories\Contracts;

use Default\Url\Module\Data\CreateUrlData;
use Default\Url\Module\Data\UpdateUrlData;
use Default\Url\Module\Entities\Contracts\HasUrl;
use Default\Url\Module\Entities\Url;
use Illuminate\Database\Eloquent\Collection;

interface UrlRepositoryContract
{
    public function existsByEntity(HasUrl $model): bool;

    public function existsByPath(string $path): bool;

    public function findByPath(string $path): Url;

    public function existsById(string $modelId, ?string $modelType = null): bool;

    public function findById(string $modelId, ?string $modelType = null): Url;

    /**
     * @return Collection<HasUrl>
     */
    public function getDescendants(HasUrl $model): Collection;

    public function create(HasUrl $model, CreateUrlData $data): Url;

    public function update(HasUrl $model, UpdateUrlData $data): void;
}
