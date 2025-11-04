<?php

declare(strict_types=1);

namespace Default\Url\Module\Providers;

use App\Providers\AbstractModuleServiceProvider;
use Default\Url\Module\Entities\Url;

class UrlServiceProvider extends AbstractModuleServiceProvider
{
    protected string $name = 'Url';

    protected string $nameLower = Url::MORPH_ALIAS;

    protected array $morphMap = [Url::class];

    protected bool $hasMigrations = true;

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
