<?php

declare(strict_types=1);

namespace Shop\Category\Module\Actions;

final class DeleteCategoryAction extends AbstractCategoryAction
{
    public function handle(): void
    {
        $this->validate();

        $this->repository->delete($this->category);
    }
}
