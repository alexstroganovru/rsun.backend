<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Services;

use Illuminate\Database\Eloquent\Collection;
use Payment\Invoice\Module\Actions\ChangeStatusInvoiceAction;
use Payment\Invoice\Module\Actions\CloneInvoiceAction;
use Payment\Invoice\Module\Actions\DeleteInvoiceAction;
use Payment\Invoice\Module\Actions\Item\ClearInvoiceItemListAction;
use Payment\Invoice\Module\Actions\Item\CreateInvoiceItemAction;
use Payment\Invoice\Module\Actions\Item\DeleteInvoiceItemListAction;
use Payment\Invoice\Module\Actions\Item\GetInvoiceItemAction;
use Payment\Invoice\Module\Actions\UpdateInvoiceAction;
use Payment\Invoice\Module\Data\Invoice\ChangeStatusInvoiceData;
use Payment\Invoice\Module\Data\Invoice\UpdateInvoiceData;
use Payment\Invoice\Module\Data\InvoiceItem\CreateInvoiceItemData;
use Payment\Invoice\Module\Data\InvoiceItem\DeleteInvoiceItemListData;
use Payment\Invoice\Module\Data\InvoiceItem\GetInvoiceItemData;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Entities\InvoiceItem;
use Payment\Invoice\Module\Repositories\Contracts\InvoiceRepositoryContract;
use Payment\Invoice\Module\Services\Contracts\InvoiceItemServiceContract;
use Payment\Invoice\Module\Services\Contracts\InvoiceServiceContract;

final class InvoiceService extends AbstractService implements InvoiceServiceContract
{
    private Invoice $invoice;

    public function __construct(
        Invoice $invoice,
        private readonly InvoiceRepositoryContract $repository,
    ) {
        $this->set($invoice);
    }

    public function __clone(): void
    {
        $this->set($this->clone(withItemList: true));
    }

    public function get(): Invoice
    {
        return $this->invoice;
    }

    public function set(Invoice $invoice): self
    {
        $this->invoice = $this->repository->load($invoice);

        return $this;
    }

    public function refresh(): self
    {
        $this->invoice = $this->repository->fresh($this->invoice);

        return $this;
    }

    public function clone(bool $withItemList = true): Invoice
    {
        return (new CloneInvoiceAction($this->invoice, $withItemList))->handle();
    }

    public function update(UpdateInvoiceData $data, bool $refresh = false): self
    {
        (new UpdateInvoiceAction($this->invoice, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    public function delete(): void
    {
        (new DeleteInvoiceAction($this->invoice))->handle();
    }

    public function changeStatus(ChangeStatusInvoiceData $data, bool $refresh = false): self
    {
        (new ChangeStatusInvoiceAction($this->invoice, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    // ---

    /** @return Collection<InvoiceItem> */
    public function getItemList(): Collection
    {
        return $this->invoice->itemList;
    }

    public function getItem(GetInvoiceItemData $data): InvoiceItem
    {
        return (new GetInvoiceItemAction($this->invoice, $data))->handle();
    }

    public function addItem(CreateInvoiceItemData $data, bool $refresh = false): InvoiceItem
    {
        $invoiceItem = (new CreateInvoiceItemAction($this->invoice, $data))->handle();

        $refresh && $this->refresh();

        return $invoiceItem;
    }

    public function item(InvoiceItem $invoiceItem): InvoiceItemServiceContract
    {
        return new InvoiceItemService($this->invoice, $invoiceItem, $this->repository->item());
    }

    public function deleteItemList(DeleteInvoiceItemListData $data, bool $refresh = false): self
    {
        (new DeleteInvoiceItemListAction($this->invoice, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    public function clearItemList(bool $refresh = false): self
    {
        (new ClearInvoiceItemListAction($this->invoice))->handle();

        return $refresh ? $this->refresh() : $this;
    }
}
