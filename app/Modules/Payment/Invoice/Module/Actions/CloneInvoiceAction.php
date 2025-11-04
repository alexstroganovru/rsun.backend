<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Actions;

use Payment\Invoice\Module\Data\Invoice\CreateInvoiceData;
use Payment\Invoice\Module\Data\InvoiceItem\CreateInvoiceItemData;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Entities\InvoiceItem;
use Payment\Invoice\Module\Services\InvoiceManager;

final class CloneInvoiceAction extends AbstractAction
{
    public function __construct(
        public Invoice $oldInvoice,
        public bool $withItemList = true,
    ) {
        parent::__construct();
    }

    public function handle(): Invoice
    {
        $service = InvoiceManager::byNew(CreateInvoiceData::fromEntity($this->oldInvoice));

        if (! $this->withItemList) {
            return $service->get();
        }

        $this->oldInvoice->itemList
            ->each(static fn (InvoiceItem $invoiceItem) => $service->addItem(CreateInvoiceItemData::fromEntity($invoiceItem)));

        return $service->refresh()->get();
    }
}
