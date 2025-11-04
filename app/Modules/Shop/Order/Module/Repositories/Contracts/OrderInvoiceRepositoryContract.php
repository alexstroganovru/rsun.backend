<?php

declare(strict_types=1);

namespace Shop\Order\Module\Repositories\Contracts;

use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Repositories\Contracts\InvoiceRepositoryContract;
use Shop\Order\Module\Entities\Order;

interface OrderInvoiceRepositoryContract
{
    public function realInvoice(): InvoiceRepositoryContract;

    // ---

    public function existsById(Order $order, string $invoiceId): bool;

    public function existsByActive(Order $order): bool;

    public function findById(Order $order, string $invoiceId): Invoice;

    public function findByActive(Order $order): Invoice;

    public function load(Order $order, string|array $relationship = []): Order;

    public function attachToOrder(Order $order, Invoice $invoice): void;

    public function deleteById(Order $order, string $invoiceId): void;

    public function deleteAll(Order $order): void;
}
