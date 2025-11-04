<?php

declare(strict_types=1);

namespace Shop\Coupon\Module\Providers;

use App\Providers\AbstractModuleServiceProvider;
use Shop\Coupon\Module\Entities\Coupon;

class CouponServiceProvider extends AbstractModuleServiceProvider
{
    protected string $name = 'Coupon';

    protected string $nameLower = Coupon::MORPH_ALIAS;

    protected array $morphMap = [Coupon::class];

    protected bool $hasMigrations = true;

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
