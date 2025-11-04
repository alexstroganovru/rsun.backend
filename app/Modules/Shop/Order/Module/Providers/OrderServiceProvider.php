<?php

declare(strict_types=1);

namespace Shop\Order\Module\Providers;

use App\Providers\AbstractModuleServiceProvider;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Entities\OrderContact;
use Shop\Order\Module\Entities\OrderCoupon;
use Shop\Order\Module\Entities\OrderDiscount;
use Shop\Order\Module\Entities\OrderProduct;

class OrderServiceProvider extends AbstractModuleServiceProvider
{
    protected string $name = 'Order';

    protected string $nameLower = Order::MORPH_ALIAS;

    protected array $morphMap = [
        Order::class,
        OrderContact::class,
        OrderProduct::class,
        OrderCoupon::class,
        OrderDiscount::class,
    ];

    protected bool $hasMigrations = true;

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
