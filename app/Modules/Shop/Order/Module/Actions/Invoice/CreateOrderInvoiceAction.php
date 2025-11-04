<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Invoice;

use DB;
use Payment\Invoice\Module\Data\Invoice\CreateInvoiceData;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Services\InvoiceManager;
use Shop\Order\Module\Data\Order\Invoice\CreateOrderInvoiceData;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Exceptions\Rule\OrderInvoice\OrderInvoiceActiveAlreadyExists;

final class CreateOrderInvoiceAction extends AbstractOrderInvoiceAction
{
    public function __construct(
        public Order $order,
        public CreateOrderInvoiceData $data
    ) {
        parent::__construct($order);
    }

    public function handle(): Invoice
    {
        $this->validate();

        return DB::transaction(function (): Invoice {
            $invoice = InvoiceManager::byNew(CreateInvoiceData::from($this->data))->get();

            $this->repository->invoice()->attachToOrder($this->order, $invoice);

            return $invoice;
        });
    }

    public function validate(): void
    {
        parent::validate();

        $this->repository->invoice()->existsByActive($this->order) &&
        throw new OrderInvoiceActiveAlreadyExists();
    }
}
