<?php

declare(strict_types=1);

namespace Default\User\Module\Providers;

use App\Providers\AbstractBindServiceProvider;
use Default\User\Module\Repositories\Contracts\UserRepositoryContract;
use Default\User\Module\Repositories\UserRepository;
use Default\User\Module\Services\Contracts\UserServiceContract;
use Default\User\Module\Services\UserService;

final class BindServiceProvider extends AbstractBindServiceProvider
{
    protected function repositories(): void
    {
        $this->app->bind(UserRepositoryContract::class, UserRepository::class);
    }

    protected function services(): void
    {
        $this->app->bind(UserServiceContract::class, UserService::class);
    }
}
