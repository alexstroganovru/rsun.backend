<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Coupon;

use Shop\Order\Module\Actions\AbstractOrderAction;
use Shop\Order\Module\Dictionaries\OrderDictionary;
use Shop\Order\Module\Enums\OrderStatusEnum;
use Shop\Order\Module\Exceptions\Entity\Order\OrderIsEmpty;
use Shop\Order\Module\Exceptions\Rule\OrderCoupon\OrderCouponDisableChange;

abstract class AbstractOrderCouponAction extends AbstractOrderAction
{
    public function validate(): void
    {
        parent::validate();

        $this->order->productList->isEmpty() && throw new OrderIsEmpty();

        OrderStatusEnum::checkDisableChangeCouponList($this->order->{OrderDictionary::FIELD_STATUS}) &&
        throw new OrderCouponDisableChange();
    }
}
