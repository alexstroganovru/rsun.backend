<?php

declare(strict_types=1);

namespace Shop\Coupon\Module\Providers;

use App\Providers\AbstractBindServiceProvider;
use Shop\Coupon\Module\Repositories\Contracts\CouponRepositoryContract;
use Shop\Coupon\Module\Repositories\CouponRepository;
use Shop\Coupon\Module\Services\Contracts\CouponServiceContract;
use Shop\Coupon\Module\Services\CouponService;

final class BindServiceProvider extends AbstractBindServiceProvider
{
    protected function repositories(): void
    {
        $this->app->bind(CouponRepositoryContract::class, CouponRepository::class);
    }

    protected function services(): void
    {
        $this->app->bind(CouponServiceContract::class, CouponService::class);
    }
}
