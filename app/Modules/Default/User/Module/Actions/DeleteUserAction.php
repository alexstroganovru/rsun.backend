<?php

declare(strict_types=1);

namespace Default\User\Module\Actions;

final class DeleteUserAction extends AbstractUserAction
{
    public function handle(): void
    {
        $this->validate();

        $this->repository->delete($this->user);
    }
}
