<?php

declare(strict_types=1);

namespace Default\Company\Module\Providers;

use App\Providers\AbstractModuleServiceProvider;
use Default\Company\Module\Entities\Company;

class CompanyServiceProvider extends AbstractModuleServiceProvider
{
    protected string $name = 'Company';

    protected string $nameLower = Company::MORPH_ALIAS;

    protected array $morphMap = [Company::class];

    protected bool $hasMigrations = true;

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
