<?php

declare(strict_types=1);

namespace Http\Admin\Module\Services\Shop;

use Http\Admin\Module\Repositories\Contracts\Shop\AdminShopCouponHttpRepositoryContract;
use Http\Admin\Module\Services\AbstractService;
use Http\Admin\Module\Services\Contracts\Shop\AdminShopCouponHttpServiceContract;
use Shop\Coupon\Module\Data\Coupon\UpdateCouponData;
use Shop\Coupon\Module\Entities\Coupon;
use Shop\Coupon\Module\Services\Contracts\CouponServiceContract;
use Shop\Coupon\Module\Services\CouponManager;

class AdminShopCouponHttpService extends AbstractService implements AdminShopCouponHttpServiceContract
{
    private CouponServiceContract $service;

    public function __construct(
        private readonly Coupon $coupon,
        private readonly AdminShopCouponHttpRepositoryContract $repository
    ) {
        $this->service = CouponManager::service($this->coupon);
    }

    public function update(UpdateCouponData $data): Coupon
    {
        return $this->service->update($data, refresh: true)->get();
    }

    public function delete(): void
    {
        $this->service->delete();
    }
}
