<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Services\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Payment\Invoice\Module\Data\Invoice\ChangeStatusInvoiceData;
use Payment\Invoice\Module\Data\Invoice\UpdateInvoiceData;
use Payment\Invoice\Module\Data\InvoiceItem\CreateInvoiceItemData;
use Payment\Invoice\Module\Data\InvoiceItem\DeleteInvoiceItemListData;
use Payment\Invoice\Module\Data\InvoiceItem\GetInvoiceItemData;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Entities\InvoiceItem;

interface InvoiceServiceContract
{
    public function get(): Invoice;

    public function set(Invoice $invoice): self;

    public function refresh(): self;

    public function clone(bool $withItemList = true): Invoice;

    public function update(UpdateInvoiceData $data, bool $refresh = false): self;

    public function delete(): void;

    public function changeStatus(ChangeStatusInvoiceData $data, bool $refresh = false): self;

    // ---

    /** @return Collection<InvoiceItem> */
    public function getItemList(): Collection;

    public function getItem(GetInvoiceItemData $data): InvoiceItem;

    public function addItem(CreateInvoiceItemData $data, bool $refresh = false): InvoiceItem;

    public function item(InvoiceItem $invoiceItem): InvoiceItemServiceContract;

    public function deleteItemList(DeleteInvoiceItemListData $data, bool $refresh = false): self;

    public function clearItemList(bool $refresh = false): self;
}
