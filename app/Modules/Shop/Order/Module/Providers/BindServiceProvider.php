<?php

declare(strict_types=1);

namespace Shop\Order\Module\Providers;

use App\Providers\AbstractBindServiceProvider;
use Shop\Order\Module\Repositories\Contracts\OrderContactRepositoryContract;
use Shop\Order\Module\Repositories\Contracts\OrderCouponRepositoryContract;
use Shop\Order\Module\Repositories\Contracts\OrderDiscountRepositoryContract;
use Shop\Order\Module\Repositories\Contracts\OrderInvoiceRepositoryContract;
use Shop\Order\Module\Repositories\Contracts\OrderProductRepositoryContract;
use Shop\Order\Module\Repositories\Contracts\OrderRepositoryContract;
use Shop\Order\Module\Repositories\OrderContactRepository;
use Shop\Order\Module\Repositories\OrderCouponRepository;
use Shop\Order\Module\Repositories\OrderDiscountRepository;
use Shop\Order\Module\Repositories\OrderInvoiceRepository;
use Shop\Order\Module\Repositories\OrderProductRepository;
use Shop\Order\Module\Repositories\OrderRepository;
use Shop\Order\Module\Services\Contracts\OrderServiceContract;
use Shop\Order\Module\Services\OrderService;

final class BindServiceProvider extends AbstractBindServiceProvider
{
    protected function repositories(): void
    {
        $this->app->bind(OrderInvoiceRepositoryContract::class, OrderInvoiceRepository::class);
        $this->app->bind(OrderDiscountRepositoryContract::class, OrderDiscountRepository::class);
        $this->app->bind(OrderCouponRepositoryContract::class, OrderCouponRepository::class);
        $this->app->bind(OrderProductRepositoryContract::class, OrderProductRepository::class);
        $this->app->bind(OrderContactRepositoryContract::class, OrderContactRepository::class);
        $this->app->bind(OrderRepositoryContract::class, OrderRepository::class);
    }

    protected function services(): void
    {
        $this->app->bind(OrderServiceContract::class, OrderService::class);
    }
}
