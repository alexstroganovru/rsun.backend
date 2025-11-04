<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Repositories\Contracts;

use Payment\Invoice\Module\Data\Invoice\ChangeStatusInvoiceData;
use Payment\Invoice\Module\Data\Invoice\CreateInvoiceData;
use Payment\Invoice\Module\Data\Invoice\UpdateInvoiceData;
use Payment\Invoice\Module\Entities\Invoice;

interface InvoiceRepositoryContract
{
    public function item(): InvoiceItemRepositoryContract;

    public function existsById(string $invoiceId): bool;

    public function findById(string $invoiceId): Invoice;

    public function load(Invoice $invoice, string|array $relationship = []): Invoice;

    public function fresh(Invoice $invoice): Invoice;

    public function create(CreateInvoiceData $data): Invoice;

    public function update(Invoice $invoice, UpdateInvoiceData $data): void;

    public function delete(Invoice $invoice): void;

    public function changeStatus(Invoice $invoice, ChangeStatusInvoiceData $data): void;
}
