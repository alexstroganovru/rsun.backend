<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Services;

use Payment\Invoice\Module\Actions\Item\DeleteInvoiceItemAction;
use Payment\Invoice\Module\Actions\Item\UpdateInvoiceItemAction;
use Payment\Invoice\Module\Data\InvoiceItem\UpdateInvoiceItemData;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Entities\InvoiceItem;
use Payment\Invoice\Module\Exceptions\Entity\InvoiceItem\InvoiceItemNotFound;
use Payment\Invoice\Module\Repositories\Contracts\InvoiceItemRepositoryContract;
use Payment\Invoice\Module\Services\Contracts\InvoiceItemServiceContract;

final class InvoiceItemService extends AbstractService implements InvoiceItemServiceContract
{
    private InvoiceItem $invoiceItem;

    public function __construct(
        private readonly Invoice $invoice,
        InvoiceItem $invoiceItem,
        private readonly InvoiceItemRepositoryContract $repository,
    ) {
        $this->set($invoiceItem);
    }

    public function get(): InvoiceItem
    {
        return $this->invoiceItem;
    }

    public function set(InvoiceItem $invoiceItem): self
    {
        $this->invoice->getKey() !== $invoiceItem->getInvoiceId() ?? throw new InvoiceItemNotFound();

        $this->invoiceItem = $invoiceItem;

        return $this;
    }

    public function refresh(): self
    {
        $this->invoiceItem = $this->repository->fresh($this->invoice, $this->invoiceItem);

        return $this;
    }

    public function update(UpdateInvoiceItemData $data, bool $refresh = false): self
    {
        (new UpdateInvoiceItemAction($this->invoice, $this->invoiceItem, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    public function delete(): void
    {
        (new DeleteInvoiceItemAction($this->invoice, $this->invoiceItem))->handle();
    }
}
