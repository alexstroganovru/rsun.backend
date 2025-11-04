<?php

declare(strict_types=1);

namespace Default\Component\Module\Actions;

final class DeleteComponentAction extends AbstractComponentAction
{
    public function handle(): void
    {
        $this->validate();

        $this->repository->delete($this->component);
    }
}
