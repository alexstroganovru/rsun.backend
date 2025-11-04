<?php

declare(strict_types=1);

namespace Default\User\Module\Providers;

use App\Providers\AbstractModuleServiceProvider;
use Default\User\Module\Entities\User;

class UserServiceProvider extends AbstractModuleServiceProvider
{
    protected string $name = 'User';

    protected string $nameLower = User::MORPH_ALIAS;

    protected array $morphMap = [User::class];

    protected bool $hasMigrations = true;

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
