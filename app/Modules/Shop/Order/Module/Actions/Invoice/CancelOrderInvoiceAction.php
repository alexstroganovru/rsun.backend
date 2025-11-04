<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Invoice;

use Payment\Invoice\Module\Services\InvoiceManager;
use Shop\Order\Module\Data\Order\Invoice\CancelOrderInvoiceData;
use Shop\Order\Module\Entities\Order;

final class CancelOrderInvoiceAction extends AbstractOrderInvoiceAction
{
    public function __construct(
        public Order $order,
        public CancelOrderInvoiceData $data
    ) {
        parent::__construct($order);
    }

    public function handle(): void
    {
        $invoice = $this->repository->invoice()->findById($this->order, $this->data->invoiceId);

        $this->validate();

        InvoiceManager::service($invoice)->delete();
    }
}
