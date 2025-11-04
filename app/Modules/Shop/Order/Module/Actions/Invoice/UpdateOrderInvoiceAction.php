<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Invoice;

use Payment\Invoice\Module\Data\Invoice\UpdateInvoiceData;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Services\InvoiceManager;
use Shop\Order\Module\Data\Order\Invoice\UpdateOrderInvoiceData;
use Shop\Order\Module\Entities\Order;

final class UpdateOrderInvoiceAction extends AbstractOrderInvoiceAction
{
    public function __construct(
        public Order $order,
        public UpdateOrderInvoiceData $data
    ) {
        parent::__construct($order);
    }

    public function handle(): Invoice
    {
        $invoice = $this->repository->invoice()->findById($this->order, $this->data->invoiceId);

        $this->validate();

        return InvoiceManager::service($invoice)
            ->update(UpdateInvoiceData::from($this->data), true)
            ->get();
    }
}
