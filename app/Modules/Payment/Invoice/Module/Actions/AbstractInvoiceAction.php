<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Actions;

use Payment\Invoice\Module\Dictionaries\InvoiceDictionary;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Enums\InvoiceStatusEnum;
use Payment\Invoice\Module\Exceptions\Rule\Invoice\InvoiceDisableChange;

abstract class AbstractInvoiceAction extends AbstractAction
{
    public function __construct(public Invoice $invoice)
    {
        parent::__construct();
    }

    public function validate(): void
    {
        InvoiceStatusEnum::checkDisableChange($this->invoice->{InvoiceDictionary::FIELD_STATUS}) &&
        throw new InvoiceDisableChange();
    }
}
