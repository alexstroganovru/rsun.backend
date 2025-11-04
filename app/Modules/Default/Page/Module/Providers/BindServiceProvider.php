<?php

declare(strict_types=1);

namespace Default\Page\Module\Providers;

use App\Providers\AbstractBindServiceProvider;
use Default\Page\Module\Repositories\Contracts\PageComponentRepositoryContract;
use Default\Page\Module\Repositories\Contracts\PageRepositoryContract;
use Default\Page\Module\Repositories\PageComponentRepository;
use Default\Page\Module\Repositories\PageRepository;
use Default\Page\Module\Services\Contracts\PageComponentServiceContract;
use Default\Page\Module\Services\Contracts\PageServiceContract;
use Default\Page\Module\Services\PageComponentService;
use Default\Page\Module\Services\PageService;

final class BindServiceProvider extends AbstractBindServiceProvider
{
    protected function repositories(): void
    {
        $this->app->bind(PageComponentRepositoryContract::class, PageComponentRepository::class);
        $this->app->bind(PageRepositoryContract::class, PageRepository::class);
    }

    protected function services(): void
    {
        $this->app->bind(PageComponentServiceContract::class, PageComponentService::class);
        $this->app->bind(PageServiceContract::class, PageService::class);
    }
}
