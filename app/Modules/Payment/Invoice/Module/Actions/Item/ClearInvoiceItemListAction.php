<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Actions\Item;

use Payment\Invoice\Module\Actions\AbstractInvoiceAction;

final class ClearInvoiceItemListAction extends AbstractInvoiceAction
{
    public function handle(): void
    {
        $this->validate();

        $this->repository->item()->deleteAll($this->invoice);
    }
}
