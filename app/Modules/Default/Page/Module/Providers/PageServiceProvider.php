<?php

declare(strict_types=1);

namespace Default\Page\Module\Providers;

use App\Providers\AbstractModuleServiceProvider;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Entities\PageComponent;

class PageServiceProvider extends AbstractModuleServiceProvider
{
    protected string $name = 'Page';

    protected string $nameLower = Page::MORPH_ALIAS;

    protected array $morphMap = [Page::class, PageComponent::class];

    protected bool $hasMigrations = true;

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
