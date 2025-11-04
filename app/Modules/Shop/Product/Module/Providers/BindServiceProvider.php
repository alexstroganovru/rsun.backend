<?php

declare(strict_types=1);

namespace Shop\Product\Module\Providers;

use App\Providers\AbstractBindServiceProvider;
use Shop\Product\Module\Repositories\Contracts\ProductRepositoryContract;
use Shop\Product\Module\Repositories\ProductRepository;
use Shop\Product\Module\Services\Contracts\ProductServiceContract;
use Shop\Product\Module\Services\ProductService;

final class BindServiceProvider extends AbstractBindServiceProvider
{
    protected function repositories(): void
    {
        $this->app->bind(ProductRepositoryContract::class, ProductRepository::class);
    }

    protected function services(): void
    {
        $this->app->bind(ProductServiceContract::class, ProductService::class);
    }
}
