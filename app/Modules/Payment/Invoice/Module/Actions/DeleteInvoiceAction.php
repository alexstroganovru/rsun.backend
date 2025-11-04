<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Actions;

use Payment\Invoice\Module\Dictionaries\InvoiceDictionary;
use Payment\Invoice\Module\Enums\InvoiceStatusEnum;
use Payment\Invoice\Module\Exceptions\Rule\Invoice\InvoiceCannotBeDeleted;

final class DeleteInvoiceAction extends AbstractInvoiceAction
{
    public function handle(): void
    {
        $this->validate();

        $this->repository->delete($this->invoice);
    }

    public function validate(): void
    {
        InvoiceStatusEnum::checkDisableDelete($this->invoice->{InvoiceDictionary::FIELD_STATUS}) &&
        throw new InvoiceCannotBeDeleted();
    }
}
