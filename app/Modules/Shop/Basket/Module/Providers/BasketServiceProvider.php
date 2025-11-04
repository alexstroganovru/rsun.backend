<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Providers;

use App\Providers\AbstractModuleServiceProvider;
use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Entities\BasketCoupon;
use Shop\Basket\Module\Entities\BasketDiscount;
use Shop\Basket\Module\Entities\BasketProduct;

class BasketServiceProvider extends AbstractModuleServiceProvider
{
    protected string $name = 'Basket';

    protected string $nameLower = Basket::MORPH_ALIAS;

    protected array $morphMap = [Basket::class, BasketProduct::class, BasketCoupon::class, BasketDiscount::class];

    protected bool $hasMigrations = true;

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
