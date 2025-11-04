<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Discount;

use Shop\Order\Module\Actions\AbstractOrderAction;
use Shop\Order\Module\Dictionaries\OrderDictionary;
use Shop\Order\Module\Enums\OrderStatusEnum;
use Shop\Order\Module\Exceptions\Entity\Order\OrderIsEmpty;
use Shop\Order\Module\Exceptions\Rule\OrderDiscount\OrderDiscountDisableChange;

abstract class AbstractOrderDiscountAction extends AbstractOrderAction
{
    public function validate(): void
    {
        parent::validate();

        $this->order->productList->isEmpty() && throw new OrderIsEmpty();

        OrderStatusEnum::checkDisableChangeDiscountList($this->order->{OrderDictionary::FIELD_STATUS}) &&
        throw new OrderDiscountDisableChange();
    }
}
