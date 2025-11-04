<?php

declare(strict_types=1);

namespace Shop\Coupon\Module\Actions;

use Shop\Coupon\Module\Data\Coupon\CreateCouponData;
use Shop\Coupon\Module\Entities\Coupon;

final class CreateCouponAction extends AbstractAction
{
    public function __construct(public CreateCouponData $data)
    {
        parent::__construct();
    }

    public function handle(): Coupon
    {
        return $this->repository->create($this->data);
    }
}
