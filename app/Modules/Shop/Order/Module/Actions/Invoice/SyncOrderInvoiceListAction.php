<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Invoice;

use Payment\Invoice\Module\Entities\Invoice;
use Shop\Order\Module\Exceptions\Entity\Order\OrderIsEmpty;
use Shop\Order\Module\Exceptions\Rule\OrderInvoice\OrderInvoiceDisableChange;

final class SyncOrderInvoiceListAction extends AbstractOrderInvoiceAction
{
    private bool $change = false;

    public function handle(): bool
    {
        if ($this->order->invoiceList->isEmpty()) {
            return $this->change;
        }

        try {
            $this->processInvoiceList();
        } catch (OrderIsEmpty) {
            $this->clearInvoiceList();
        } catch (OrderInvoiceDisableChange) {
            // ---
        }

        return $this->change;
    }

    private function clearInvoiceList(): void
    {
        (new ClearOrderInvoiceListAction($this->order))->handle();

        $this->change = true;
    }

    private function processInvoiceList(): void
    {
        $this->change = $this->order->invoiceList->filter(
            fn (Invoice $orderInvoice) => (new SyncOrderInvoiceAction($this->order, $orderInvoice))->handle()
        )->isNotEmpty();
    }
}
