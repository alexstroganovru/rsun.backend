<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Actions\Item;

use Payment\Invoice\Module\Actions\AbstractInvoiceAction;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Entities\InvoiceItem;

final class DeleteInvoiceItemAction extends AbstractInvoiceAction
{
    public function __construct(
        public Invoice $invoice,
        public InvoiceItem $invoiceItem,
    ) {
        parent::__construct($invoice);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->item()->delete($this->invoice, $this->invoiceItem);
    }
}
