<?php

declare(strict_types=1);

namespace Shop\Category\Module\Providers;

use App\Providers\AbstractModuleServiceProvider;
use Shop\Category\Module\Entities\Category;

class CategoryServiceProvider extends AbstractModuleServiceProvider
{
    protected string $name = 'Category';

    protected string $nameLower = Category::MORPH_ALIAS;

    protected array $morphMap = [Category::class];

    protected bool $hasMigrations = true;

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
