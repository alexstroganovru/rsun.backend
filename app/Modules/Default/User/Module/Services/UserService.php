<?php

declare(strict_types=1);

namespace Default\User\Module\Services;

use Default\User\Module\Actions\ChangeStatusUserAction;
use Default\User\Module\Actions\DeleteUserAction;
use Default\User\Module\Actions\UpdateUserAction;
use Default\User\Module\Data\User\ChangeStatusUserData;
use Default\User\Module\Data\User\UpdateUserData;
use Default\User\Module\Entities\User;
use Default\User\Module\Repositories\Contracts\UserRepositoryContract;
use Default\User\Module\Services\Contracts\UserServiceContract;

final class UserService extends AbstractService implements UserServiceContract
{
    private User $user;

    public function __construct(
        User $user,
        private readonly UserRepositoryContract $repository,
    ) {
        $this->set($user);
    }

    public function get(): User
    {
        return $this->user;
    }

    public function set(User $user): self
    {
        $this->user = $this->repository->load($user);

        return $this;
    }

    public function refresh(): self
    {
        $this->user = $this->repository->fresh($this->user);

        return $this;
    }

    public function update(UpdateUserData $data, bool $refresh = false): self
    {
        (new UpdateUserAction($this->user, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    public function delete(): void
    {
        (new DeleteUserAction($this->user))->handle();
    }

    public function changeStatus(ChangeStatusUserData $data, bool $refresh = false): self
    {
        (new ChangeStatusUserAction($this->user, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }
}
