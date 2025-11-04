<?php

declare(strict_types=1);

namespace Shop\Order\Module\Repositories;

use DB;
use Payment\Invoice\Module\Dictionaries\InvoiceDictionary;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Enums\InvoiceStatusEnum;
use Payment\Invoice\Module\Exceptions\Entity\Invoice\InvoiceNotFound;
use Payment\Invoice\Module\Repositories\Contracts\InvoiceRepositoryContract;
use Project\Default\Module\Exceptions\Entity\Order\OrderNotAttachToProject;
use Shop\Order\Module\Dictionaries\OrderDictionary;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Repositories\Contracts\OrderInvoiceRepositoryContract;
use Throwable;

final readonly class OrderInvoiceRepository extends AbstractRepository implements OrderInvoiceRepositoryContract
{
    private array $defaultRelationships;

    public function __construct(
        public InvoiceRepositoryContract $realInvoice,
    ) {
        $this->defaultRelationships = [
            OrderDictionary::RELATIONSHIP_ORDER_INVOICE_LIST,
            OrderDictionary::RELATIONSHIP_ORDER_INVOICE_LIST_WITH_ITEM_LIST,
        ];
    }

    public function realInvoice(): InvoiceRepositoryContract
    {
        return $this->realInvoice;
    }

    // ---

    public function existsById(Order $order, string $invoiceId): bool
    {
        return $order->invoiceList()->whereKey($invoiceId)->exists();
    }

    public function existsByActive(Order $order): bool
    {
        return $order->invoiceList()
            ->where(InvoiceDictionary::FIELD_STATUS, InvoiceStatusEnum::availableChange())
            ->exists();
    }

    public function findById(Order $order, string $invoiceId): Invoice
    {
        return $order->invoiceList()->whereKey($invoiceId)
            ->first() ?? throw new InvoiceNotFound();
    }

    public function findByActive(Order $order): Invoice
    {
        return $order->invoiceList()
            ->where(InvoiceDictionary::FIELD_STATUS, InvoiceStatusEnum::availableChange())
            ->first() ?? throw new InvoiceNotFound();
    }

    public function load(Order $order, string|array $relationship = []): Order
    {
        if (is_string($relationship)) {
            $relationship = ! str_contains($relationship, ',') ? [$relationship] : explode(',', $relationship);
        }

        $relationship = array_map(static fn (string $element) => mb_trim($element), $relationship);

        $order->load(array_unique(array_merge($relationship, $this->defaultRelationships)));

        return $order;
    }

    public function attachToOrder(Order $order, Invoice $invoice): void
    {
        try {
            DB::transaction(static fn () => $order->invoiceList()->attach($invoice));
        } catch (Throwable $e) {
            report($e);
            throw new OrderNotAttachToProject();
        }
    }

    public function deleteById(Order $order, string $invoiceId): void
    {
        $invoice = $this->findById($order, $invoiceId);

        $this->realInvoice()->delete($invoice);
    }

    public function deleteAll(Order $order): void
    {
        $invoiceListId = $order->invoiceList()->pluck(InvoiceDictionary::FIELD_ID);

        $order->invoiceList()->whereKey($invoiceListId)->delete();
    }
}
