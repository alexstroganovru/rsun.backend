<?php

declare(strict_types=1);

namespace Media\Default\Module\Providers;

use App\Providers\AbstractModuleServiceProvider;
use App\Providers\Traits\HasConfig;
use Media\Image\Module\Providers\BindServiceProvider;

class MediaServiceProvider extends AbstractModuleServiceProvider
{
    use HasConfig;

    protected string $name = 'Media';

    protected string $nameLower = 'media';

    protected bool $hasMigrations = true;

    public function boot(): void
    {
        $this->registerMediaLibraryConfig();

        parent::boot();
    }

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }

    protected function registerMediaLibraryConfig(): void
    {
        $this->publishes([
            module_path($this->name, 'config/media-library.php') => config_path('media-library.php'),
        ], 'config');

        $this->mergeConfigFrom(module_path($this->name, 'config/media-library.php'), 'media-library');
    }
}
