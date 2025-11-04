<?php

declare(strict_types=1);

namespace Default\Url\Module\Repositories;

use App\Dictionaries\ModelDictionary;
use DB;
use Default\Url\Module\Data\CreateUrlData;
use Default\Url\Module\Data\UpdateUrlData;
use Default\Url\Module\Dictionaries\UrlDictionary;
use Default\Url\Module\Entities\Contracts\HasUrl;
use Default\Url\Module\Entities\Url;
use Default\Url\Module\Exceptions\Entity\UrlNotCreated;
use Default\Url\Module\Exceptions\Entity\UrlNotFound;
use Default\Url\Module\Exceptions\Entity\UrlNotUpdated;
use Default\Url\Module\Exceptions\Entity\UrlParentNotFound;
use Default\Url\Module\Repositories\Contracts\UrlRepositoryContract;
use Illuminate\Database\Eloquent\Collection;
use Throwable;

final readonly class UrlRepository extends AbstractRepository implements UrlRepositoryContract
{
    public function existsById(string $modelId, ?string $modelType = null): bool
    {
        return Url::query()->where(ModelDictionary::FIELD_MORPH_ID, $modelId)
            ->when(
                ($modelType !== null),
                static fn ($query) => $query->where(ModelDictionary::FIELD_MORPH_TYPE, $modelType)
            )
            ->exists();
    }

    public function existsByEntity(HasUrl $model): bool
    {
        return $model->url()->exists();
    }

    public function existsByPath(string $path): bool
    {
        return Url::query()->where(UrlDictionary::FIELD_PATH, $path)->exists();
    }

    public function findById(string $modelId, ?string $modelType = null): Url
    {
        return Url::query()->where(ModelDictionary::FIELD_MORPH_ID, $modelId)
            ->when(
                ($modelType !== null),
                static fn ($query) => $query->where(ModelDictionary::FIELD_MORPH_TYPE, $modelType)
            )
            ->first() ?? throw new UrlParentNotFound();
    }

    public function findByPath(string $path): Url
    {
        return Url::query()->where(UrlDictionary::FIELD_PATH, $path)->first() ?? throw new UrlNotFound();
    }

    /** @return Collection<HasUrl> */
    public function getDescendants(HasUrl $model): Collection
    {
        return $model->descendants()->with(UrlDictionary::RELATIONSHIP_URL)->defaultOrder()->get()->linkNodes();
    }

    public function create(HasUrl $model, CreateUrlData $data): Url
    {
        try {
            return DB::transaction(static fn (): Url => $model->url()->create([
                UrlDictionary::FIELD_PARENT_ID => $data->parent_id,

                UrlDictionary::FIELD_SLUG => $data->slug,
                UrlDictionary::FIELD_PATH => $data->path,
            ]));
        } catch (Throwable $e) {
            report($e);
            throw new UrlNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function update(HasUrl $model, UpdateUrlData $data): void
    {
        try {
            DB::transaction(static fn () => $model->url()->update([
                ...($data->parent_id !== null ? [
                    UrlDictionary::FIELD_PARENT_ID => $data->parent_id,
                ] : []),

                UrlDictionary::FIELD_SLUG => $data->slug,
                UrlDictionary::FIELD_PATH => $data->path,
            ]));
        } catch (Throwable $e) {
            report($e);
            throw new UrlNotUpdated($e->getMessage(), previous: $e);
        }
    }
}
