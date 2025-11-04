<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Actions\Item;

use Payment\Invoice\Module\Actions\AbstractInvoiceAction;
use Payment\Invoice\Module\Data\InvoiceItem\DeleteInvoiceItemListData;
use Payment\Invoice\Module\Entities\Invoice;

final class DeleteInvoiceItemListAction extends AbstractInvoiceAction
{
    public function __construct(
        public Invoice $invoice,
        public DeleteInvoiceItemListData $data
    ) {
        parent::__construct($invoice);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->item()->deleteList($this->invoice, $this->data->itemIdList);
    }
}
