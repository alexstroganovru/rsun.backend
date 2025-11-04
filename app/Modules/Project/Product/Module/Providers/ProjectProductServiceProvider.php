<?php

declare(strict_types=1);

namespace Project\Product\Module\Providers;

use App\Providers\AbstractModuleServiceProvider;
use Project\Product\Module\Entities\ProjectProduct;

class ProjectProductServiceProvider extends AbstractModuleServiceProvider
{
    protected string $name = 'ProjectProduct';

    protected string $nameLower = ProjectProduct::MORPH_ALIAS;

    protected array $morphMap = [ProjectProduct::class];

    protected bool $hasMigrations = true;

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
