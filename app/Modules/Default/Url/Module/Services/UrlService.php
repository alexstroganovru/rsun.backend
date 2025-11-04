<?php

declare(strict_types=1);

namespace Default\Url\Module\Services;

use DB;
use Default\Url\Module\Data\CreateUrlData;
use Default\Url\Module\Data\UpdateUrlData;
use Default\Url\Module\Dictionaries\UrlDictionary;
use Default\Url\Module\Entities\Contracts\HasUrl;
use Default\Url\Module\Entities\Url;
use Default\Url\Module\Exceptions\Entity\UrlFound;
use Default\Url\Module\Exceptions\Entity\UrlNotFound;
use Default\Url\Module\Exceptions\Entity\UrlNotUnique;
use Default\Url\Module\Exceptions\Entity\UrlParentNotAccess;
use Default\Url\Module\Exceptions\Entity\UrlParentNotFound;
use Default\Url\Module\Repositories\Contracts\UrlRepositoryContract;
use Default\Url\Module\Services\Contracts\UrlServiceContract;
use Illuminate\Database\Eloquent\Collection;
use Str;
use Throwable;

class UrlService extends AbstractService implements UrlServiceContract
{
    public const string STOP_EXTENSION = '.html';

    public function __construct(
        private readonly UrlRepositoryContract $repository,
    ) {}

    public function generateSlug(int|string $slug = 4): string
    {
        if (is_string($slug) && str_ends_with($slug, self::STOP_EXTENSION)) {
            return implode('.', array_map(
                fn ($slug) => $this->generateSlug($slug),
                explode('.', $slug)
            ));
        }

        return str(is_int($slug) ? Str::random($slug) : $slug)->slug()->toString();
    }

    public function create(HasUrl $model, CreateUrlData $data): Url
    {
        $this->repository->existsByEntity($model) && throw new UrlFound();

        if ($data->parent_id) {
            $parent = $this->repository->findById($data->parent_id, $data->parent_type);
            str_ends_with($parent->getPath(), self::STOP_EXTENSION) && throw new UrlParentNotAccess();
        }

        $dataNew = CreateUrlData::from(! blank($data->path) ? $data : [
            ...$data->toArray(),
            ...$this->generatePathData($data),
        ]);

        return $this->repository->create($model, $dataNew);
    }

    public function update(HasUrl $model, UpdateUrlData $data): void
    {
        ! $this->repository->existsByEntity($model) && throw new UrlNotFound();

        if ($data->parent_id) {
            $parent = $this->repository->findById($data->parent_id, $data->parent_type);
            str_ends_with($parent->getPath(), self::STOP_EXTENSION) && throw new UrlParentNotAccess();
        }

        $requestNew = UpdateUrlData::from(! blank($data->path) ? $data : [
            ...$data->toArray(),
            ...$this->generatePathData($data),
        ]);

        $this->repository->update($model, $requestNew);
        $model->clearUrlCache();

        $descendants = $this->repository->getDescendants($model);
        if ($descendants->isNotEmpty()) {
            str_ends_with($requestNew->slug, self::STOP_EXTENSION) && $descendants->isNotEmpty() &&
            throw new UrlParentNotAccess();

            $descendants->isNotEmpty() &&
            $this->updateDescendantPaths($descendants, $requestNew->path);
        }
    }

    /**
     * @param  Collection<HasUrl>  $descendants
     *
     * @throws Throwable
     */
    private function updateDescendantPaths(Collection $descendants, string $newPath): void
    {
        DB::transaction(fn () => $descendants->each(
            fn (HasUrl $descendant) => $this->update($descendant, UpdateUrlData::from([
                UrlDictionary::FIELD_SLUG => $descendant->url->slug,
                UrlDictionary::FIELD_PATH => $newPath.'/'.$descendant->url->slug,
            ]))
        ));
    }

    private function generatePathData(CreateUrlData|UpdateUrlData $data): array
    {
        try {
            ! $data->parent_id && throw new UrlParentNotFound();

            $parent = $this->repository->findById($data->parent_id, $data->parent_type);

            $originPath = $path = $parent->getPath();
            $parentId = $parent->getKey();

            str_contains($path, self::STOP_EXTENSION) && throw new UrlParentNotAccess();
        } catch (UrlParentNotFound) {
            $originPath = $path = '';
            $parentId = null;
        }

        $slug = $this->generateSlug($data->slug);

        $path .= '/'.$slug;

        if (! $this->repository->existsByPath($path)) {
            return [
                UrlDictionary::FIELD_PATH => $path,
                UrlDictionary::FIELD_SLUG => $slug,
                UrlDictionary::FIELD_PARENT_ID => $parentId,
            ];
        }

        ! $data->regenerateSlug && throw new UrlNotUnique();

        return $this->autogenerateUniquePathData($originPath, $slug, $parentId);
    }

    private function autogenerateUniquePathData(string $path, string $slug, ?string $parentId = null): array
    {
        $originalPath = $path;
        $originalSlug = $slug;

        while ($this->repository->existsByPath($path)) {
            if (str_contains($originalSlug, self::STOP_EXTENSION)) {
                $slugArray = explode('.', $originalSlug);
                $slugArray[0] .= '-'.$this->generateSlug();

                $slug = implode('.', $slugArray);
            } else {
                $slug = $originalSlug.'-'.$this->generateSlug();
            }

            $path = $originalPath.'/'.$slug;
        }

        return [
            UrlDictionary::FIELD_PATH => $path,
            UrlDictionary::FIELD_SLUG => $slug,
            UrlDictionary::FIELD_PARENT_ID => $parentId,
        ];
    }
}
