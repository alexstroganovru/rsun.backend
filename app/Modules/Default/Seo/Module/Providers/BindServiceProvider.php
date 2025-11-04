<?php

declare(strict_types=1);

namespace Default\Seo\Module\Providers;

use App\Providers\AbstractBindServiceProvider;
use Default\Seo\Module\Repositories\Contracts\SeoRepositoryContract;
use Default\Seo\Module\Repositories\SeoRepository;
use Default\Seo\Module\Services\Contracts\SeoServiceContract;
use Default\Seo\Module\Services\SeoService;

final class BindServiceProvider extends AbstractBindServiceProvider
{
    protected function repositories(): void
    {
        $this->app->bind(SeoRepositoryContract::class, SeoRepository::class);
    }

    protected function services(): void
    {
        $this->app->bind(SeoServiceContract::class, SeoService::class);
    }
}
