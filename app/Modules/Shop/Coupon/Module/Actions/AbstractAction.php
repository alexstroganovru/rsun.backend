<?php

declare(strict_types=1);

namespace Shop\Coupon\Module\Actions;

use App\Actions\AbstractAction as BaseAction;
use Shop\Coupon\Module\Repositories\Contracts\CouponRepositoryContract;
use Shop\Coupon\Module\Services\CouponManager;

abstract class AbstractAction extends BaseAction
{
    protected readonly CouponRepositoryContract $repository;

    public function __construct()
    {
        $this->repository = CouponManager::repository();
    }
}
