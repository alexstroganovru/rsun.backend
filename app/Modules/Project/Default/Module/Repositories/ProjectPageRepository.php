<?php

declare(strict_types=1);

namespace Project\Default\Module\Repositories;

use DB;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Exceptions\Entity\Page\PageNotFound;
use Default\Page\Module\Repositories\Contracts\PageRepositoryContract;
use Default\Url\Module\Dictionaries\UrlDictionary;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Entities\Project;
use Project\Default\Module\Exceptions\Entity\Page\NotAttachToErrorPage;
use Project\Default\Module\Exceptions\Entity\Page\NotAttachToIndexPage;
use Project\Default\Module\Exceptions\Entity\Page\PageNotAttachToProject;
use Project\Default\Module\Repositories\Contracts\Config\ProjectUrlRepositoryContract;
use Project\Default\Module\Repositories\Contracts\ProjectPageRepositoryContract;
use Throwable;

final readonly class ProjectPageRepository extends AbstractRepository implements ProjectPageRepositoryContract
{
    private array $defaultRelationships;

    public function __construct(
        public PageRepositoryContract $realPage,

        public ProjectUrlRepositoryContract $url,
    ) {
        $this->defaultRelationships = [];
    }

    public function realPage(): PageRepositoryContract
    {
        return $this->realPage;
    }

    public function url(): ProjectUrlRepositoryContract
    {
        return $this->url;
    }

    // ---

    public function load(Project $project, Page $page, array|string $relationship = []): Page
    {
        $page = $this->findById($project, $page->getKey());

        if (is_string($relationship)) {
            $relationship = ! str_contains($relationship, ',') ? [$relationship] : explode(',', $relationship);
        }

        $relationship = collect($relationship)->map(static fn (string $element) => mb_trim($element))->all();

        $page->load(array_unique(array_merge($relationship, $this->defaultRelationships)));

        return $page;
    }

    public function fresh(Project $project, Page $page): Page
    {
        return $this->findById($project, $page->getKey());
    }

    public function existsById(Project $project, string $pageId): bool
    {
        return $project->pageList()->whereKey($pageId)->exists();
    }

    public function existsByPath(Project $project, string $path): bool
    {
        return $project->pageList()
            ->withWhereHas(
                UrlDictionary::RELATIONSHIP_URL,
                static fn ($query) => $query->where(UrlDictionary::FIELD_PATH, $path)
            )
            ->exists();
    }

    public function findById(Project $project, string $pageId): Page
    {
        return $project->pageList()->whereKey($pageId)->first() ?? throw new PageNotFound();
    }

    public function findByPath(Project $project, string $path): Page
    {
        return $project->pageList()
            ->withWhereHas(
                UrlDictionary::RELATIONSHIP_URL,
                static fn ($query) => $query->where(UrlDictionary::FIELD_PATH, $path)
            )
            ->first() ?? throw new PageNotFound();
    }

    public function attachToProject(Project $project, Page $page): void
    {
        try {
            DB::transaction(static fn () => $page->forceFill([
                ProjectDictionary::FIELD_RELATION_ID => $project->getKey(),
            ])->save());
        } catch (Throwable $e) {
            report($e);
            throw new PageNotAttachToProject();
        }
    }

    public function attachToIndex(Project $project, Page $page): void
    {
        $page = $this->findById($project, $page->getKey());

        try {
            DB::transaction(static fn () => $project->update([
                ProjectDictionary::FIELD_INDEX_PAGE_ID => $page->getKey(),
            ]));
        } catch (Throwable $e) {
            report($e);
            throw new NotAttachToIndexPage();
        }
    }

    public function attachToError(Project $project, Page $page): void
    {
        $page = $this->findById($project, $page->getKey());

        try {
            DB::transaction(static fn () => $project->update([
                ProjectDictionary::FIELD_ERROR_PAGE_ID => $page->getKey(),
            ]));
        } catch (Throwable $e) {
            report($e);
            throw new NotAttachToErrorPage();
        }
    }
}
