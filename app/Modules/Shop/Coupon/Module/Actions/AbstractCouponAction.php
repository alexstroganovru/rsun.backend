<?php

declare(strict_types=1);

namespace Shop\Coupon\Module\Actions;

use Shop\Coupon\Module\Entities\Coupon;

abstract class AbstractCouponAction extends AbstractAction
{
    public function __construct(public Coupon $coupon)
    {
        parent::__construct();
    }

    public function validate(): void {}
}
