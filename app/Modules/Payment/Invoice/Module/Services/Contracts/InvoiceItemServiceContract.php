<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Services\Contracts;

use Payment\Invoice\Module\Data\InvoiceItem\UpdateInvoiceItemData;
use Payment\Invoice\Module\Entities\InvoiceItem;

interface InvoiceItemServiceContract
{
    public function get(): InvoiceItem;

    public function set(InvoiceItem $invoiceItem): self;

    public function refresh(): self;

    public function update(UpdateInvoiceItemData $data, bool $refresh = false): self;

    public function delete(): void;
}
