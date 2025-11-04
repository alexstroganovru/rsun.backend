<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Invoice;

use Payment\Invoice\Module\Data\InvoiceItem\CreateInvoiceItemData;
use Payment\Invoice\Module\Data\InvoiceItem\DeleteInvoiceItemListData;
use Payment\Invoice\Module\Data\InvoiceItem\GetInvoiceItemData;
use Payment\Invoice\Module\Data\InvoiceItem\UpdateInvoiceItemData;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Entities\InvoiceItem;
use Payment\Invoice\Module\Exceptions\Entity\InvoiceItem\InvoiceItemNotFound;
use Payment\Invoice\Module\Services\Contracts\InvoiceServiceContract;
use Payment\Invoice\Module\Services\InvoiceManager;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Entities\OrderProduct;
use Shop\Order\Module\Exceptions\Entity\Order\OrderIsEmpty;

final class SyncOrderInvoiceAction extends AbstractOrderInvoiceAction
{
    private InvoiceServiceContract $service;

    private bool $change = false;

    public function __construct(
        public Order $order,
        private Invoice $orderInvoice,
    ) {
        parent::__construct($order);

        $this->service = InvoiceManager::service($orderInvoice);
    }

    public function handle(): bool
    {
        $this->validate();

        $this->processInvoiceItemList();

        return $this->change;
    }

    public function validate(): void
    {
        parent::validate();

        $this->order->productList->isEmpty() && throw new OrderIsEmpty();
    }

    private function processInvoiceItemList(): void
    {
        $newInvoiceItemIdList = $this->order->productList
            ->map(fn (OrderProduct $orderProduct): InvoiceItem => $this->handleOrderProduct($orderProduct))
            ->map(static fn (InvoiceItem $invoiceItem): string => $invoiceItem->getKey())
            ->toArray();

        $oldInvoiceItemIdList = $this->orderInvoice->itemList
            ->where(fn (InvoiceItem $oldInvoiceItem) => ! in_array($oldInvoiceItem->getKey(), $newInvoiceItemIdList, true))
            ->map(static fn (InvoiceItem $invoiceItem): string => $invoiceItem->getKey())
            ->filter();

        if ($oldInvoiceItemIdList->isEmpty()) {
            return;
        }

        $data = DeleteInvoiceItemListData::from(['itemIdList' => $oldInvoiceItemIdList->toArray()]);
        $this->service->deleteItemList($data);
    }

    private function handleOrderProduct(OrderProduct $orderProduct): InvoiceItem
    {
        $data = $this->generateOrderProductData($orderProduct);

        try {
            $invoiceItem = $this->service->getItem(GetInvoiceItemData::from($data));

            if (
                $invoiceItem->price === $orderProduct->price &&
                $invoiceItem->quantity === $orderProduct->quantity &&
                $invoiceItem->discount === $data['discount'] // TODO: заменить проверку если требуется
            ) {
                return $invoiceItem;
            }

            $this->change = true;
            return $this->service->item($invoiceItem)
                ->update(UpdateInvoiceItemData::from($data), refresh: true)
                ->get();
        } catch (InvoiceItemNotFound) {
            $this->change = true;
            return $this->service->addItem(CreateInvoiceItemData::from($data));
        }
    }

    private function generateOrderProductData(OrderProduct $orderProduct): array
    {
        return [
            'title' => $orderProduct->title,

            'price' => $orderProduct->price,
            'currency' => $orderProduct->currency,
            'discount' => 0, // TODO: добавить скидку на единицу товара
            'quantity' => $orderProduct->quantity,

            'productId' => $orderProduct->getProductId(),
        ];
    }
}
