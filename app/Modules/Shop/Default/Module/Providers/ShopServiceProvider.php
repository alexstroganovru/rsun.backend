<?php

declare(strict_types=1);

namespace Shop\Default\Module\Providers;

use App\Providers\AbstractModuleServiceProvider;

class ShopServiceProvider extends AbstractModuleServiceProvider
{
    protected string $name = 'Shop';

    protected string $nameLower = 'shop';

    protected bool $hasMigrations = true;

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
