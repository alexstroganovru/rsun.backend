<?php

declare(strict_types=1);

namespace Project\Menu\Module\Providers;

use App\Providers\AbstractModuleServiceProvider;
use Project\Menu\Module\Entities\ProjectMenu;
use Project\Menu\Module\Entities\ProjectMenuElement;

class ProjectMenuServiceProvider extends AbstractModuleServiceProvider
{
    protected string $name = 'ProjectMenu';

    protected string $nameLower = ProjectMenu::MORPH_ALIAS;

    protected array $morphMap = [ProjectMenu::class, ProjectMenuElement::class];

    protected bool $hasMigrations = true;

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
