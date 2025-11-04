<?php

declare(strict_types=1);

namespace Default\Url\Module\Providers;

use App\Providers\AbstractBindServiceProvider;
use Default\Url\Module\Repositories\Contracts\UrlRepositoryContract;
use Default\Url\Module\Repositories\UrlRepository;
use Default\Url\Module\Services\Contracts\UrlServiceContract;
use Default\Url\Module\Services\UrlService;

final class BindServiceProvider extends AbstractBindServiceProvider
{
    protected function repositories(): void
    {
        $this->app->bind(UrlRepositoryContract::class, UrlRepository::class);
    }

    protected function services(): void
    {
        $this->app->bind(UrlServiceContract::class, UrlService::class);
    }
}
