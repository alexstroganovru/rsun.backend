<?php

declare(strict_types=1);

namespace Project\Default\Module\Repositories\Config;

use App\Dictionaries\ModelDictionary;
use Default\Page\Module\Dictionaries\PageDictionary;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Exceptions\Entity\Page\PageNotFound;
use Default\Url\Module\Dictionaries\UrlDictionary;
use Default\Url\Module\Entities\Contracts\HasUrl;
use Default\Url\Module\Entities\Url;
use Default\Url\Module\Exceptions\Entity\UrlParentNotFound;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Entities\Project;
use Project\Default\Module\Repositories\AbstractRepository;
use Project\Default\Module\Repositories\Contracts\Config\ProjectUrlRepositoryContract;

final readonly class ProjectUrlRepository extends AbstractRepository implements ProjectUrlRepositoryContract
{
    public function existsById(Project $project, string $modelId, ?string $modelType = null): bool
    {
        return Url::query()->where(ModelDictionary::FIELD_MORPH_ID, $modelId)
            ->when(
                ($modelType !== null),
                static fn ($query) => $query->where(ModelDictionary::FIELD_MORPH_TYPE, $modelType)
            )
            /*
            ->whereHas(
                ModelDictionary::FIELD_MORPH,
                static fn ($query) => $query->where(Project::FIELD_RELATION_ID, $project->getKey())
            )
            */
            // TODO: сделан костыль так как test'ы ругались если есть идеи как переписать - супер.
            ->when(
                $modelType === null || $modelType === Page::MORPH_ALIAS || $modelType === Page::class,
                static fn ($query) => $query->whereExists(
                    static fn ($subquery) => $subquery->selectRaw(1)
                        ->from(PageDictionary::TABLE)
                        ->whereColumn(
                            PageDictionary::TABLE.'.'.PageDictionary::FIELD_ID,
                            UrlDictionary::TABLE.'.'.ModelDictionary::FIELD_MORPH_ID
                        )
                        ->where(PageDictionary::TABLE.'.'.ProjectDictionary::FIELD_RELATION_ID, $project->getKey())
                )
            )
            ->exists();
    }

    public function findById(Project $project, string $modelId, ?string $modelType = null): HasUrl
    {
        /** @var HasUrl $model */
        $model = Url::query()->where(ModelDictionary::FIELD_MORPH_ID, $modelId)
            ->when(
                ($modelType !== null),
                static fn ($query) => $query->where(ModelDictionary::FIELD_MORPH_TYPE, $modelType)
            )
            ->whereHas(
                ModelDictionary::FIELD_MORPH,
                static fn ($query) => $query->where(ProjectDictionary::FIELD_RELATION_ID, $project->getKey())
            )
            ->firstOr(static fn () => throw new UrlParentNotFound())
            ->model;

        return $model;
    }

    public function findByPath(Project $project, string $path): HasUrl
    {
        /** @var HasUrl $model */
        $model = Url::query()->where(UrlDictionary::FIELD_PATH, $path)
            ->whereHas(
                ModelDictionary::FIELD_MORPH,
                static fn ($query) => $query->where(ProjectDictionary::FIELD_RELATION_ID, $project->getKey())
            )
            ->join(
                PageDictionary::TABLE,
                PageDictionary::TABLE.'.'.ModelDictionary::FIELD_ID,
                '=',
                UrlDictionary::TABLE.'.'.ModelDictionary::FIELD_MORPH_ID
            )
            ->where(PageDictionary::TABLE.'.'.ProjectDictionary::FIELD_RELATION_ID, $project->getKey())
            ->firstOr(static fn () => throw new PageNotFound())
            ->model;

        return $model;
    }
}
