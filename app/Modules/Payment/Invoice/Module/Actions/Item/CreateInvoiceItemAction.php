<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Actions\Item;

use Payment\Invoice\Module\Actions\AbstractInvoiceAction;
use Payment\Invoice\Module\Data\InvoiceItem\CreateInvoiceItemData;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Entities\InvoiceItem;

final class CreateInvoiceItemAction extends AbstractInvoiceAction
{
    public function __construct(
        public Invoice $invoice,
        public CreateInvoiceItemData $data
    ) {
        parent::__construct($invoice);
    }

    public function handle(): InvoiceItem
    {
        $this->validate();

        return $this->repository->item()->create($this->invoice, $this->data);
    }
}
