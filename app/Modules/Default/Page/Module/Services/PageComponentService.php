<?php

declare(strict_types=1);

namespace Default\Page\Module\Services;

use Default\Page\Module\Actions\PageComponent\ChangeStatusPageComponentAction;
use Default\Page\Module\Actions\PageComponent\DeletePageComponentAction;
use Default\Page\Module\Actions\PageComponent\UpdatePageComponentAction;
use Default\Page\Module\Data\PageComponent\ChangeStatusPageComponentData;
use Default\Page\Module\Data\PageComponent\UpdatePageComponentData;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Entities\PageComponent;
use Default\Page\Module\Exceptions\Entity\PageComponent\PageComponentNotFound;
use Default\Page\Module\Repositories\Contracts\PageComponentRepositoryContract;
use Default\Page\Module\Services\Contracts\PageComponentServiceContract;

final class PageComponentService extends AbstractService implements PageComponentServiceContract
{
    private PageComponent $pageComponent;

    public function __construct(
        private readonly Page $page,
        PageComponent $pageComponent,
        private readonly PageComponentRepositoryContract $repository,
    ) {
        $this->set($pageComponent);
    }

    public function get(): PageComponent
    {
        return $this->pageComponent;
    }

    public function set(PageComponent $pageComponent): self
    {
        $pageComponent->getPageId() !== $this->page->getKey() && throw new PageComponentNotFound();

        $this->pageComponent = $this->repository->load($this->page, $pageComponent);

        return $this;
    }

    public function refresh(): self
    {
        $this->pageComponent = $this->repository->fresh($this->page, $this->pageComponent);

        return $this;
    }

    public function update(UpdatePageComponentData $data, bool $refresh = false): self
    {
        (new UpdatePageComponentAction($this->page, $this->pageComponent, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    public function delete(): void
    {
        (new DeletePageComponentAction($this->page, $this->pageComponent))->handle();
    }

    public function changeStatus(ChangeStatusPageComponentData $data, bool $refresh = false): self
    {
        (new ChangeStatusPageComponentAction($this->page, $this->pageComponent, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }
}
