<?php

declare(strict_types=1);

namespace Default\User\Module\Services;

use Default\User\Module\Actions\CreateUserAction;
use Default\User\Module\Data\User\CreateUserData;
use Default\User\Module\Entities\User;
use Default\User\Module\Repositories\Contracts\UserRepositoryContract;
use Default\User\Module\Repositories\UserRepository;
use Default\User\Module\Services\Contracts\UserServiceContract;

final class UserManager
{
    public static function byNew(CreateUserData $data): UserServiceContract
    {
        return self::service((new CreateUserAction($data))->handle());
    }

    // ---

    public static function service(User $user): UserServiceContract
    {
        return self::factory()
            ->withModel($user)
            ->make();
    }

    public static function repository(): UserRepositoryContract
    {
        return new UserRepository();
        // return app()->make(UserRepositoryContract::class); // FIXME: NOT IDEAS WHY NOT WORKING
    }

    // ---

    private static function factory(): UserServiceFactory
    {
        return new UserServiceFactory();
    }
}
