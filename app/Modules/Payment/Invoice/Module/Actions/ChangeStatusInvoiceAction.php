<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Actions;

use Payment\Invoice\Module\Data\Invoice\ChangeStatusInvoiceData;
use Payment\Invoice\Module\Dictionaries\InvoiceDictionary;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Enums\InvoiceStatusEnum;
use Payment\Invoice\Module\Exceptions\Entity\Invoice\InvoiceDisabledChangeStatus;
use Payment\Invoice\Module\Exceptions\Entity\Invoice\InvoiceNotChangeStatus;

final class ChangeStatusInvoiceAction extends AbstractAction
{
    public function __construct(
        public Invoice $invoice,
        public ChangeStatusInvoiceData $data
    ) {
        parent::__construct();
    }

    public function handle(): void
    {
        if ($this->invoice->{InvoiceDictionary::FIELD_STATUS} === $this->data->status) {
            return;
        }

        match ($this->invoice->status) {
            InvoiceStatusEnum::PAID => throw new InvoiceDisabledChangeStatus('The invoice disable change status because it is already paid'),
            default => null
        };

        match ($this->data->status) {
            InvoiceStatusEnum::NEW => throw new InvoiceNotChangeStatus('The invoice cannot change the status to NEW'),
            // TODO: добавить обработку статусов
            default => $this->repository->changeStatus($this->invoice, $this->data)
        };
    }
}
