<?php

declare(strict_types=1);

namespace Shop\Coupon\Module\Services;

use Shop\Coupon\Module\Actions\CreateCouponAction;
use Shop\Coupon\Module\Data\Coupon\CreateCouponData;
use Shop\Coupon\Module\Entities\Coupon;
use Shop\Coupon\Module\Repositories\Contracts\CouponRepositoryContract;
use Shop\Coupon\Module\Repositories\CouponRepository;
use Shop\Coupon\Module\Services\Contracts\CouponServiceContract;

final class CouponManager
{
    public static function byNew(CreateCouponData $data): CouponServiceContract
    {
        return self::service((new CreateCouponAction($data))->handle());
    }

    // ---

    public static function service(Coupon $coupon): CouponServiceContract
    {
        return self::factory()
            ->withModel($coupon)
            ->make();
    }

    public static function repository(): CouponRepositoryContract
    {
        return new CouponRepository();
        // return app()->make(CouponRepositoryContract::class); // FIXME: NOT IDEAS WHY NOT WORKING
    }

    // ---

    private static function factory(): CouponServiceFactory
    {
        return new CouponServiceFactory();
    }
}
