<?php

declare(strict_types=1);

namespace Project\Default\Module\Providers;

use App\Providers\AbstractModuleServiceProvider;
use Project\Default\Module\Entities\Project;

class ProjectServiceProvider extends AbstractModuleServiceProvider
{
    protected string $name = 'Project';

    protected string $nameLower = Project::MORPH_ALIAS;

    protected array $morphMap = [Project::class];

    protected bool $hasMigrations = true;

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
