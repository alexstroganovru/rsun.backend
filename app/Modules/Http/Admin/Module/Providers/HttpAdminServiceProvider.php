<?php

declare(strict_types=1);

namespace Http\Admin\Module\Providers;

use App\Providers\AbstractModuleServiceProvider;

class HttpAdminServiceProvider extends AbstractModuleServiceProvider
{
    protected string $name = 'HttpAdmin';

    protected string $nameLower = 'http_admin';

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
        $this->app->register(MoonShineServiceProvider::class);
    }
}
