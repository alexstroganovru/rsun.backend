<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Providers;

use App\Providers\AbstractBindServiceProvider;
use Shop\Basket\Module\Repositories\BasketCouponRepository;
use Shop\Basket\Module\Repositories\BasketDiscountRepository;
use Shop\Basket\Module\Repositories\BasketProductRepository;
use Shop\Basket\Module\Repositories\BasketRepository;
use Shop\Basket\Module\Repositories\Contracts\BasketCouponRepositoryContract;
use Shop\Basket\Module\Repositories\Contracts\BasketDiscountRepositoryContract;
use Shop\Basket\Module\Repositories\Contracts\BasketProductRepositoryContract;
use Shop\Basket\Module\Repositories\Contracts\BasketRepositoryContract;
use Shop\Basket\Module\Services\BasketService;
use Shop\Basket\Module\Services\Contracts\BasketServiceContract;

final class BindServiceProvider extends AbstractBindServiceProvider
{
    protected function repositories(): void
    {
        $this->app->bind(BasketProductRepositoryContract::class, BasketProductRepository::class);
        $this->app->bind(BasketDiscountRepositoryContract::class, BasketDiscountRepository::class);
        $this->app->bind(BasketCouponRepositoryContract::class, BasketCouponRepository::class);
        $this->app->bind(BasketRepositoryContract::class, BasketRepository::class);
    }

    protected function services(): void
    {
        $this->app->bind(BasketServiceContract::class, BasketService::class);
    }
}
