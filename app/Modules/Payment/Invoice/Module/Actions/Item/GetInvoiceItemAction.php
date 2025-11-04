<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Actions\Item;

use Payment\Invoice\Module\Actions\AbstractInvoiceAction;
use Payment\Invoice\Module\Data\InvoiceItem\GetInvoiceItemData;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Entities\InvoiceItem;
use Payment\Invoice\Module\Exceptions\Entity\InvoiceItem\InvoiceItemNotFound;

final class GetInvoiceItemAction extends AbstractInvoiceAction
{
    public function __construct(
        public Invoice $invoice,
        public GetInvoiceItemData $data
    ) {
        parent::__construct($invoice);
    }

    public function handle(): InvoiceItem
    {
        if ($this->data->invoiceItemId !== null) {
            return $this->repository->item()->findById($this->invoice, $this->data->invoiceItemId);
        }

        if ($this->data->title !== null) {
            return $this->repository->item()
                ->findByTitleAndProductId($this->invoice, $this->data->title, $this->data->productId);
        }

        throw new InvoiceItemNotFound();
    }
}
