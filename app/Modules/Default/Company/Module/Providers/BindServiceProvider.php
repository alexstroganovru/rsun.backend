<?php

declare(strict_types=1);

namespace Default\Company\Module\Providers;

use App\Providers\AbstractBindServiceProvider;
use Default\Company\Module\Repositories\CompanyRepository;
use Default\Company\Module\Repositories\Contracts\CompanyRepositoryContract;
use Default\Company\Module\Services\CompanyService;
use Default\Company\Module\Services\Contracts\CompanyServiceContract;

final class BindServiceProvider extends AbstractBindServiceProvider
{
    protected function repositories(): void
    {
        $this->app->bind(CompanyRepositoryContract::class, CompanyRepository::class);
    }

    protected function services(): void
    {
        $this->app->bind(CompanyServiceContract::class, CompanyService::class);
    }
}
