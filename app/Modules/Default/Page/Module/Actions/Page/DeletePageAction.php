<?php

declare(strict_types=1);

namespace Default\Page\Module\Actions\Page;

final class DeletePageAction extends AbstractPageAction
{
    public function handle(): void
    {
        $this->validate();

        $this->repository->delete($this->page);
    }
}
