<?php

declare(strict_types=1);

namespace Project\Default\Module\Services;

use Default\Page\Module\Data\Page\ChangeStatusPageData;
use Default\Page\Module\Data\Page\UpdatePageData;
use Default\Page\Module\Data\PageComponent\CreatePageComponentData;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Entities\PageComponent;
use Default\Page\Module\Exceptions\Entity\Page\PageParentNotFound;
use Default\Page\Module\Services\Contracts\PageComponentServiceContract;
use Default\Page\Module\Services\Contracts\PageServiceContract;
use Default\Page\Module\Services\PageManager;
use Project\Default\Module\Entities\Project;
use Project\Default\Module\Exceptions\Entity\Page\PageNotFoundInProject;
use Project\Default\Module\Repositories\Contracts\ProjectPageRepositoryContract;
use Project\Default\Module\Services\Contracts\ProjectPageServiceContract;

final class ProjectPageService extends AbstractService implements ProjectPageServiceContract
{
    private Page $page;

    private PageServiceContract $service;

    public function __construct(
        private Project $project,
        Page $page,
        private readonly ProjectPageRepositoryContract $repository,
    ) {
        $this->set($page);

        $this->service = PageManager::service($page);
    }

    public function get(): Page
    {
        return $this->page;
    }

    public function set(Page $page): self
    {
        $this->project->getKey() !== $page->getProjectId() && throw new PageNotFoundInProject();

        $this->page = $this->repository->load($this->project, $page);

        return $this;
    }

    public function refresh(): self
    {
        $this->page = $this->repository->fresh($this->project, $this->page);

        return $this;
    }

    public function update(UpdatePageData $data, bool $refresh = false): self
    {
        $data->parent_id !== null && ! $this->repository->existsById($this->project, $data->parent_id) &&
        throw new PageParentNotFound();

        $this->service->update($data);

        return $refresh ? $this->refresh() : $this;
    }

    public function delete(): void
    {
        $this->service->delete();
    }

    public function changeStatus(ChangeStatusPageData $data, bool $refresh = false): self
    {
        $this->service->changeStatus($data);

        return $refresh ? $this->refresh() : $this;
    }

    public function attachToIndex(): void
    {
        $this->repository->attachToIndex($this->project, $this->page);
    }

    public function attachToError(): void
    {
        $this->repository->attachToError($this->project, $this->page);
    }

    // ---

    public function addComponent(CreatePageComponentData $data): PageComponent
    {
        return $this->service->addComponent($data);
    }

    public function component(PageComponent $pageComponent): PageComponentServiceContract
    {
        return $this->service->component($pageComponent);
    }
}
