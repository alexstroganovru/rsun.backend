<?php

declare(strict_types=1);

namespace Default\Page\Module\Services;

use Default\Page\Module\Actions\Page\ChangeStatusPageAction;
use Default\Page\Module\Actions\Page\DeletePageAction;
use Default\Page\Module\Actions\Page\UpdatePageAction;
use Default\Page\Module\Actions\PageComponent\CreatePageComponentAction;
use Default\Page\Module\Data\Page\ChangeStatusPageData;
use Default\Page\Module\Data\Page\UpdatePageData;
use Default\Page\Module\Data\PageComponent\CreatePageComponentData;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Entities\PageComponent;
use Default\Page\Module\Repositories\Contracts\PageRepositoryContract;
use Default\Page\Module\Services\Contracts\PageComponentServiceContract;
use Default\Page\Module\Services\Contracts\PageServiceContract;

final class PageService extends AbstractService implements PageServiceContract
{
    private Page $page;

    public function __construct(
        Page $page,
        private readonly PageRepositoryContract $repository,
    ) {
        $this->set($page);
    }

    public function get(): Page
    {
        return $this->page;
    }

    public function set(Page $page): self
    {
        $this->page = $this->repository->load($page);

        return $this;
    }

    public function refresh(): self
    {
        $this->page = $this->repository->fresh($this->page);

        return $this;
    }

    public function update(UpdatePageData $data, bool $refresh = false): self
    {
        (new UpdatePageAction($this->page, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    public function delete(): void
    {
        (new DeletePageAction($this->page))->handle();
    }

    public function changeStatus(ChangeStatusPageData $data, bool $refresh = false): self
    {
        (new ChangeStatusPageAction($this->page, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    // ---

    public function addComponent(CreatePageComponentData $data): PageComponent
    {
        return (new CreatePageComponentAction($this->page, $data))->handle();
    }

    public function component(PageComponent $pageComponent): PageComponentServiceContract
    {
        return new PageComponentService($this->page, $pageComponent, $this->repository->component());
    }
}
