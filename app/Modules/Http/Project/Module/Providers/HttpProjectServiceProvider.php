<?php

declare(strict_types=1);

namespace Http\Project\Module\Providers;

use App\Providers\AbstractModuleServiceProvider;
use App\Providers\Traits\HasTranslations;
use App\Providers\Traits\HasView;

class HttpProjectServiceProvider extends AbstractModuleServiceProvider
{
    use HasTranslations;
    use HasView;

    protected string $name = 'HttpProject';

    protected string $nameLower = 'http_project';

    protected bool $hasMigrations = true;

    public function boot(): void
    {
        parent::boot();

        $this->registerViews();
        $this->registerTranslations();

        $this->registerTenantConfig();
    }

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
        $this->app->register(RouteServiceProvider::class);
    }

    protected function registerTenantConfig(): void
    {
        $this->publishes([
            module_path($this->name, 'config/multitenancy.php') => config_path('multitenancy.php'),
        ], 'config');

        $this->mergeConfigFrom(module_path($this->name, 'config/multitenancy.php'), 'multitenancy');
    }
}
