<?php

declare(strict_types=1);

namespace Shop\Brand\Module\Providers;

use App\Providers\AbstractBindServiceProvider;
use Shop\Brand\Module\Repositories\BrandRepository;
use Shop\Brand\Module\Repositories\Contracts\BrandRepositoryContract;
use Shop\Brand\Module\Services\BrandService;
use Shop\Brand\Module\Services\Contracts\BrandServiceContract;

final class BindServiceProvider extends AbstractBindServiceProvider
{
    protected function repositories(): void
    {
        $this->app->bind(BrandRepositoryContract::class, BrandRepository::class);
    }

    protected function services(): void
    {
        $this->app->bind(BrandServiceContract::class, BrandService::class);
    }
}
