<?php

declare(strict_types=1);

namespace Default\User\Module\Services;

use Default\User\Module\Entities\User;
use Default\User\Module\Services\Contracts\UserServiceContract;

final class UserServiceFactory
{
    private User $user;

    public function withModel(User $user): self
    {
        $this->user = $user;

        return $this;
    }

    public function make(): UserServiceContract
    {
        return new UserService($this->user, UserManager::repository());
        /*
        return app()->make(UserServiceContract::class, [
            'user' => $this->user,
            'repository' => UserManager::repository(),
        ]);
        // FIXME: NOT IDEAS WHY NOT WORKING
        */
    }
}
