<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Invoice;

use Shop\Order\Module\Actions\AbstractOrderAction;
use Shop\Order\Module\Dictionaries\OrderDictionary;
use Shop\Order\Module\Enums\OrderStatusEnum;
use Shop\Order\Module\Exceptions\Rule\OrderInvoice\OrderInvoiceDisableChange;

abstract class AbstractOrderInvoiceAction extends AbstractOrderAction
{
    public function validate(): void
    {
        parent::validate();

        OrderStatusEnum::checkDisableChangeInvoiceList($this->order->{OrderDictionary::FIELD_STATUS}) &&
        throw new OrderInvoiceDisableChange();
    }
}
