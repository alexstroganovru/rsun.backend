<?php

declare(strict_types=1);

namespace Shop\Coupon\Module\Actions;

use Shop\Coupon\Module\Data\Coupon\ChangeStatusCouponData;
use Shop\Coupon\Module\Dictionaries\CouponDictionary;
use Shop\Coupon\Module\Entities\Coupon;
use Shop\Coupon\Module\Enums\CouponStatusEnum;
use Shop\Coupon\Module\Exceptions\Entity\Coupon\CouponNotChangeStatus;

final class ChangeStatusCouponAction extends AbstractCouponAction
{
    public function __construct(
        public Coupon $coupon,
        public ChangeStatusCouponData $data
    ) {
        parent::__construct($coupon);
    }

    public function handle(): void
    {
        if ($this->coupon->{CouponDictionary::FIELD_STATUS} === $this->data->status) {
            return;
        }

        $this->validate();

        match ($this->data->status) {
            CouponStatusEnum::NEW => throw new CouponNotChangeStatus('The coupon cannot change the status to NEW'),
            // TODO: добавить обработку статусов
            default => $this->repository->changeStatus($this->coupon, $this->data)
        };
    }

    public function validate(): void
    {
        parent::validate();

        match ($this->coupon->{CouponDictionary::FIELD_STATUS}) {
            // TODO: добавить обработку статусов
            default => null
        };
    }
}
