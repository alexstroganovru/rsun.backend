<?php

declare(strict_types=1);

namespace Default\User\Module\Actions;

use Default\User\Module\Data\User\UpdateUserData;
use Default\User\Module\Entities\User;

final class UpdateUserAction extends AbstractUserAction
{
    public function __construct(
        public User $user,
        public UpdateUserData $data
    ) {
        parent::__construct($user);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->update($this->user, $this->data);
    }
}
