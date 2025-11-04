<?php

declare(strict_types=1);

namespace Default\Seo\Module\Providers;

use App\Providers\AbstractModuleServiceProvider;
use Default\Seo\Module\Entities\Seo;

class SeoServiceProvider extends AbstractModuleServiceProvider
{
    protected string $name = 'Seo';

    protected string $nameLower = Seo::MORPH_ALIAS;

    protected array $morphMap = [Seo::class];

    protected bool $hasMigrations = true;

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
