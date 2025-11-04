<?php

declare(strict_types=1);

namespace Default\Page\Module\Actions\PageComponent;

final class DeletePageComponentAction extends AbstractPageComponentAction
{
    public function handle(): void
    {
        $this->validate();

        $this->repository->component->delete($this->page, $this->pageComponent);
    }
}
