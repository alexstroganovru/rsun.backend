<?php

declare(strict_types=1);

namespace Admin\Default\Module\Providers;

use Admin\Default\Module\Entities\AdminUser;
use App\Providers\AbstractModuleServiceProvider;

class AdminServiceProvider extends AbstractModuleServiceProvider
{
    protected string $name = 'Admin';

    protected string $nameLower = 'admin';

    protected array $morphMap = [AdminUser::class];

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
