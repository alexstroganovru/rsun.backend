<?php

declare(strict_types=1);

namespace Shop\Coupon\Module\Services;

use Shop\Coupon\Module\Entities\Coupon;
use Shop\Coupon\Module\Services\Contracts\CouponServiceContract;

final class CouponServiceFactory
{
    private Coupon $coupon;

    public function withModel(Coupon $coupon): self
    {
        $this->coupon = $coupon;

        return $this;
    }

    public function make(): CouponServiceContract
    {
        return new CouponService($this->coupon, CouponManager::repository());
        /*
        return app()->make(CouponServiceContract::class, [
            'coupon' => $this->coupon,
            'repository' => CouponManager::repository(),
        ]);
        // FIXME: NOT IDEAS WHY NOT WORKING
        */
    }
}
