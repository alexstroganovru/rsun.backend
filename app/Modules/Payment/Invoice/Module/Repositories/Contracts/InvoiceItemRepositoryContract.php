<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Repositories\Contracts;

use Payment\Invoice\Module\Data\InvoiceItem\CreateInvoiceItemData;
use Payment\Invoice\Module\Data\InvoiceItem\UpdateInvoiceItemData;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Entities\InvoiceItem;

interface InvoiceItemRepositoryContract
{
    public function existsById(Invoice $invoice, string $invoiceItemId): bool;

    public function findById(Invoice $invoice, string $invoiceItemId): InvoiceItem;

    public function findByTitleAndProductId(
        Invoice $invoice,
        string $title,
        ?string $productId = null
    ): InvoiceItem;

    public function fresh(Invoice $invoice, InvoiceItem $invoiceItem): InvoiceItem;

    public function create(Invoice $invoice, CreateInvoiceItemData $data): InvoiceItem;

    public function update(Invoice $invoice, InvoiceItem $invoiceItem, UpdateInvoiceItemData $data): void;

    public function delete(Invoice $invoice, InvoiceItem $invoiceItem): void;

    public function deleteList(Invoice $invoice, array $invoiceItemIdList): void;

    public function deleteAll(Invoice $invoice): void;
}
