<?php

declare(strict_types=1);

namespace Default\Page\Module\Actions\PageComponent;

use Default\Page\Module\Data\PageComponent\UpdatePageComponentData;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Entities\PageComponent;

final class UpdatePageComponentAction extends AbstractPageComponentAction
{
    public function __construct(
        public Page $page,
        public PageComponent $pageComponent,
        public UpdatePageComponentData $data
    ) {
        parent::__construct($page, $pageComponent);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->component->update($this->page, $this->pageComponent, $this->data);
    }
}
