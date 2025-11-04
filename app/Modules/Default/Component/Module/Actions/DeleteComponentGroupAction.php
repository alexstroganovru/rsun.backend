<?php

declare(strict_types=1);

namespace Default\Component\Module\Actions;

final class DeleteComponentGroupAction extends AbstractComponentGroupAction
{
    public function handle(): void
    {
        $this->validate();

        $this->repository->group()->delete($this->componentGroup);
    }
}
