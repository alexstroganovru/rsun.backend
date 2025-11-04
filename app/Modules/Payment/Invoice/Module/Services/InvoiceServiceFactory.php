<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Services;

use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Services\Contracts\InvoiceServiceContract;

final class InvoiceServiceFactory
{
    private Invoice $invoice;

    public function withModel(Invoice $invoice): self
    {
        $this->invoice = $invoice;

        return $this;
    }

    public function make(): InvoiceServiceContract
    {
        return new InvoiceService($this->invoice, InvoiceManager::repository());
        /*
        return app()->make(InvoiceServiceContract::class, [
            'invoice' => $this->invoice,
            'repository' => InvoiceManager::repository(),
        ]);
        // FIXME: NOT IDEAS WHY NOT WORKING
        */
    }
}
