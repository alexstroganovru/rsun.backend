<?php

declare(strict_types=1);

namespace Shop\Brand\Module\Providers;

use App\Providers\AbstractModuleServiceProvider;
use Shop\Brand\Module\Entities\Brand;

class BrandServiceProvider extends AbstractModuleServiceProvider
{
    protected string $name = 'Brand';

    protected string $nameLower = Brand::MORPH_ALIAS;

    protected array $morphMap = [Brand::class];

    protected bool $hasMigrations = true;

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
