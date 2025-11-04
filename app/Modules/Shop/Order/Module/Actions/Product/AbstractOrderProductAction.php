<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Product;

use Shop\Order\Module\Actions\AbstractOrderAction;
use Shop\Order\Module\Dictionaries\OrderDictionary;
use Shop\Order\Module\Enums\OrderStatusEnum;
use Shop\Order\Module\Exceptions\Rule\OrderProduct\OrderProductDisableChange;

abstract class AbstractOrderProductAction extends AbstractOrderAction
{
    public function validate(): void
    {
        parent::validate();

        OrderStatusEnum::checkDisableChangeProductList($this->order->{OrderDictionary::FIELD_STATUS}) &&
        throw new OrderProductDisableChange();
    }
}
