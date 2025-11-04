<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Contact;

use Shop\Order\Module\Actions\AbstractOrderAction;
use Shop\Order\Module\Dictionaries\OrderDictionary;
use Shop\Order\Module\Enums\OrderStatusEnum;
use Shop\Order\Module\Exceptions\Rule\OrderContact\OrderContactDisableChange;

abstract class AbstractOrderContactAction extends AbstractOrderAction
{
    public function validate(): void
    {
        parent::validate();

        OrderStatusEnum::checkDisableChangeContact($this->order->{OrderDictionary::FIELD_STATUS}) &&
        throw new OrderContactDisableChange();
    }
}
