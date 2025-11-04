<?php

declare(strict_types=1);

namespace Default\User\Module\Services\Contracts;

use Default\User\Module\Data\User\ChangeStatusUserData;
use Default\User\Module\Data\User\UpdateUserData;
use Default\User\Module\Entities\User;

interface UserServiceContract
{
    public function get(): User;

    public function set(User $user): self;

    public function refresh(): self;

    public function update(UpdateUserData $data, bool $refresh = false): self;

    public function delete(): void;

    public function changeStatus(ChangeStatusUserData $data, bool $refresh = false): self;
}
