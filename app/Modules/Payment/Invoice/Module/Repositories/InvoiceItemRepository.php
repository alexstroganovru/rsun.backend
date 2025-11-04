<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Repositories;

use App\Dictionaries\ModelDictionary;
use DB;
use Payment\Invoice\Module\Data\Invoice\Log\ClearInvoiceItemListLogData;
use Payment\Invoice\Module\Data\Invoice\Log\DeleteInvoiceItemListLogData;
use Payment\Invoice\Module\Data\Invoice\Log\DeleteInvoiceItemLogData;
use Payment\Invoice\Module\Data\Invoice\Log\UpdateInvoiceItemLogData;
use Payment\Invoice\Module\Data\InvoiceItem\CreateInvoiceItemData;
use Payment\Invoice\Module\Data\InvoiceItem\UpdateInvoiceItemData;
use Payment\Invoice\Module\Dictionaries\InvoiceItemDictionary;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Entities\InvoiceItem;
use Payment\Invoice\Module\Enums\InvoiceLogTypeEnum;
use Payment\Invoice\Module\Exceptions\Entity\InvoiceItem\InvoiceItemListNotDeleted;
use Payment\Invoice\Module\Exceptions\Entity\InvoiceItem\InvoiceItemNotCreated;
use Payment\Invoice\Module\Exceptions\Entity\InvoiceItem\InvoiceItemNotDeleted;
use Payment\Invoice\Module\Exceptions\Entity\InvoiceItem\InvoiceItemNotFound;
use Payment\Invoice\Module\Exceptions\Entity\InvoiceItem\InvoiceItemNotUpdated;
use Payment\Invoice\Module\Repositories\Contracts\InvoiceItemRepositoryContract;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Throwable;

final readonly class InvoiceItemRepository extends AbstractRepository implements InvoiceItemRepositoryContract
{
    public function existsById(Invoice $invoice, string $invoiceItemId): bool
    {
        return $invoice->itemList()->whereKey($invoiceItemId)->exists();
    }

    public function findById(Invoice $invoice, string $invoiceItemId): InvoiceItem
    {
        return $invoice->itemList()->whereKey($invoiceItemId)->first() ?? throw new InvoiceItemNotFound();
    }

    public function findByTitleAndProductId(
        Invoice $invoice,
        string $title,
        ?string $productId = null
    ): InvoiceItem {
        return $invoice->itemList()
            ->when(
                ($productId !== null),
                static fn ($query) => $query->where(ProductDictionary::FIELD_RELATION_ID, $productId)
            )
            ->when(
                ($productId === null),
                static fn ($query) => $query->whereNull(ProductDictionary::FIELD_RELATION_ID)
                    ->where(ProductDictionary::FIELD_TITLE, $title)
            )
            ->firstOr(fn () => throw new InvoiceItemNotFound());
    }

    public function fresh(Invoice $invoice, InvoiceItem $invoiceItem): InvoiceItem
    {
        return $this->findById($invoice, $invoiceItem->getKey());
    }

    public function create(Invoice $invoice, CreateInvoiceItemData $data): InvoiceItem
    {
        try {
            return DB::transaction(static function () use ($invoice, $data): InvoiceItem {
                $invoice->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => InvoiceLogTypeEnum::ITEM_NEW,
                    ModelDictionary::FIELD_DATA => $data,
                ]);

                return $invoice->itemList()->create([
                    ...$data->except('productId')->toArray(),
                    ProductDictionary::FIELD_RELATION_ID => $data->productId,
                ]);
            });
        } catch (Throwable $e) {
            report($e);
            throw new InvoiceItemNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function update(Invoice $invoice, InvoiceItem $invoiceItem, UpdateInvoiceItemData $data): void
    {
        $invoiceItem = $this->findById($invoice, $invoiceItem->getKey());

        try {
            DB::transaction(static function () use ($invoice, $invoiceItem, $data): void {
                $invoice->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => InvoiceLogTypeEnum::ITEM_UPDATE,
                    ModelDictionary::FIELD_DATA => UpdateInvoiceItemLogData::from([
                        'itemId' => $invoiceItem->getKey(),
                        'new_data' => $data,
                    ]),
                ]);

                $invoiceItem->update($data->toArray());
            });
        } catch (Throwable $e) {
            report($e);
            throw new InvoiceItemNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function delete(Invoice $invoice, InvoiceItem $invoiceItem): void
    {
        $invoiceItem = $this->findById($invoice, $invoiceItem->getKey());

        try {
            DB::transaction(static function () use ($invoice, $invoiceItem): void {
                $invoice->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => InvoiceLogTypeEnum::ITEM_DELETE,
                    ModelDictionary::FIELD_DATA => DeleteInvoiceItemLogData::from([
                        'itemId' => $invoiceItem->getKey(),
                    ]),
                ]);
                $invoiceItem->delete();
            });
        } catch (Throwable $e) {
            report($e);
            throw new InvoiceItemNotDeleted($e->getMessage(), previous: $e);
        }
    }

    public function deleteList(Invoice $invoice, array $invoiceItemIdList): void
    {
        try {
            DB::transaction(static function () use ($invoice, $invoiceItemIdList): void {
                $invoice->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => InvoiceLogTypeEnum::ITEM_LIST_DELETE,
                    ModelDictionary::FIELD_DATA => DeleteInvoiceItemListLogData::from([
                        'invoiceItemIdList' => $invoiceItemIdList,
                    ]),
                ]);
                $invoice->itemList()->whereKey($invoiceItemIdList)->delete();
            });
        } catch (Throwable $e) {
            report($e);
            throw new InvoiceItemListNotDeleted($e->getMessage(), previous: $e);
        }
    }

    public function deleteAll(Invoice $invoice): void
    {
        try {
            DB::transaction(static function () use ($invoice): void {
                $invoiceItemIdList = $invoice->itemList()->pluck(InvoiceItemDictionary::FIELD_ID);

                $invoice->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => InvoiceLogTypeEnum::ITEM_LIST_CLEAR,
                    ModelDictionary::FIELD_DATA => ClearInvoiceItemListLogData::from([
                        'invoiceItemIdList' => $invoiceItemIdList->toArray(),
                    ]),
                ]);
                $invoice->itemList()->whereKey($invoiceItemIdList)->delete();
            });
        } catch (Throwable $e) {
            report($e);
            throw new InvoiceItemListNotDeleted($e->getMessage(), previous: $e);
        }
    }
}
