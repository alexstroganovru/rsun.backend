<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Invoice;

use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Services\InvoiceManager;

final class ClearOrderInvoiceListAction extends AbstractOrderInvoiceAction
{
    public function handle(): void
    {
        if ($this->order->invoiceList->isEmpty()) {
            return;
        }

        $this->validate();

        $this->processInvoiceList();
    }

    private function processInvoiceList(): void
    {
        $this->order->invoiceList
            ->each(fn (Invoice $orderInvoice, int $index) => $this->handleOrderInvoice($orderInvoice, $index));
    }

    private function handleOrderInvoice(Invoice $orderInvoice, int $index): void
    {
        $service = InvoiceManager::service($orderInvoice);

        if ($index === 0) {
            if ($service->getItemList()->isEmpty()) {
                return;
            }

            $newInvoice = $service->clone(withItemList: false);
            $this->repository->invoice()->attachToOrder($this->order, $newInvoice);
        }

        $service->delete();
    }
}
