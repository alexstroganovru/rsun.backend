<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Actions;

use Payment\Invoice\Module\Data\Invoice\UpdateInvoiceData;
use Payment\Invoice\Module\Entities\Invoice;

final class UpdateInvoiceAction extends AbstractInvoiceAction
{
    public function __construct(
        public Invoice $invoice,
        public UpdateInvoiceData $data
    ) {
        parent::__construct($invoice);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->update($this->invoice, $this->data);
    }
}
