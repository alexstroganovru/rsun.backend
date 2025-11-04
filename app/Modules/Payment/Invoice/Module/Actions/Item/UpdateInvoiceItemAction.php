<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Actions\Item;

use Payment\Invoice\Module\Actions\AbstractInvoiceAction;
use Payment\Invoice\Module\Data\InvoiceItem\UpdateInvoiceItemData;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Entities\InvoiceItem;

final class UpdateInvoiceItemAction extends AbstractInvoiceAction
{
    public function __construct(
        public Invoice $invoice,
        public InvoiceItem $invoiceItem,
        public UpdateInvoiceItemData $data
    ) {
        parent::__construct($invoice);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->item()->update($this->invoice, $this->invoiceItem, $this->data);
    }
}
