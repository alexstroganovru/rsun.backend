<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use Payment\Invoice\Module\Data\Invoice\ChangeStatusInvoiceData;
use Payment\Invoice\Module\Data\Invoice\UpdateInvoiceData;
use Payment\Invoice\Module\Data\InvoiceItem\CreateInvoiceItemData;
use Payment\Invoice\Module\Data\InvoiceItem\DeleteInvoiceItemListData;
use Payment\Invoice\Module\Data\InvoiceItem\GetInvoiceItemData;
use Payment\Invoice\Module\Dictionaries\InvoiceDictionary;
use Payment\Invoice\Module\Dictionaries\InvoiceItemDictionary;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Entities\InvoiceItem;
use Payment\Invoice\Module\Enums\InvoiceStatusEnum;
use Payment\Invoice\Module\Enums\InvoiceTypeEnum;
use Payment\Invoice\Module\Exceptions\Entity\InvoiceItem\InvoiceItemNotFound;
use Payment\Invoice\Module\Exceptions\Rule\Invoice\InvoiceCannotBeDeleted;
use Payment\Invoice\Module\Exceptions\Rule\Invoice\InvoiceDisableChange;
use Payment\Invoice\Module\Services\InvoiceManager;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-payment', 'module-invoice');

beforeEach(function (): void {
    $this->invoice = createInvoice();
    $this->invoiceService = InvoiceManager::service($this->invoice);
});

test('successfully update invoice', function (): void {
    $data = UpdateInvoiceData::from(makeInvoiceData());

    $this->invoiceService->update($data, refresh: true);

    $findInvoice = $this->invoiceService->get();

    expect($findInvoice->type)->toBe($data->type)
        ->and($findInvoice->title)->toBe($data->title)
        ->and($findInvoice->description)->toBe($data->description);
});
test('should throw an error when updating a invoice status not available', function (): void {
    $this->invoice->forceFill([
        InvoiceDictionary::FIELD_STATUS => fake()->randomElement(InvoiceStatusEnum::disableChange()),
    ])->save();
    $this->invoiceService->refresh();

    $this->invoiceService->update(UpdateInvoiceData::from(makeInvoiceData()));
})
    ->throws(InvoiceDisableChange::class);

test('successfully delete invoice', function (): void {
    $this->invoiceService->delete();

    $existsInvoice = Invoice::query()->whereKey($this->invoiceService->get()->getKey())->exists();

    expect($existsInvoice)->toBeFalse();
});
test('should throw an error when deleting a invoice status not available', function (): void {
    $this->invoice->forceFill([
        InvoiceDictionary::FIELD_STATUS => fake()->randomElement(InvoiceStatusEnum::disableDelete()),
    ])->save();
    $this->invoiceService->refresh();

    $this->invoiceService->delete();
})
    ->throws(InvoiceCannotBeDeleted::class);

test('successfully change status invoice ---> Moved to ChangeStatusInvoiceActionTest', function (): void {
    $this->invoiceService
        ->changeStatus(ChangeStatusInvoiceData::from(['status' => InvoiceStatusEnum::NOT_PAID]));

    expect(true)->toBeTrue();
});

// ---

test('successfully receive item list in invoice', function (): void {
    $invoiceItemFirst = createInvoiceItem($this->invoice);
    $invoiceItemSecond = createInvoiceItem($this->invoice);

    $invoiceItemList = $this->invoiceService->refresh()->getItemList();

    /** @var InvoiceItem $findInvoiceItemFirst */
    $findInvoiceItemFirst = $invoiceItemList
        ->firstWhere(static fn (InvoiceItem $item): bool => $item->getKey() === $invoiceItemFirst->getKey());
    /** @var InvoiceItem $findInvoiceItemSecond */
    $findInvoiceItemSecond = $invoiceItemList
        ->firstWhere(static fn (InvoiceItem $item): bool => $item->getKey() === $invoiceItemSecond->getKey());

    expect($invoiceItemList)->toHaveCount(2)
        ->and($findInvoiceItemFirst->getKey())->toBe($invoiceItemFirst->getKey())
        ->and($findInvoiceItemFirst->title)->toBe($invoiceItemFirst->title)
        ->and($findInvoiceItemFirst->annotation)->toBe($invoiceItemFirst->annotation)
        ->and($findInvoiceItemFirst->price)->toBe($invoiceItemFirst->price)
        ->and($findInvoiceItemFirst->discount)->toBe($invoiceItemFirst->discount)
        ->and($findInvoiceItemFirst->quantity)->toBe($invoiceItemFirst->quantity)
        ->and($findInvoiceItemSecond->getKey())->toBe($invoiceItemSecond->getKey())
        ->and($findInvoiceItemSecond->title)->toBe($invoiceItemSecond->title)
        ->and($findInvoiceItemSecond->annotation)->toBe($invoiceItemSecond->annotation)
        ->and($findInvoiceItemSecond->price)->toBe($invoiceItemSecond->price)
        ->and($findInvoiceItemSecond->discount)->toBe($invoiceItemSecond->discount)
        ->and($findInvoiceItemSecond->quantity)->toBe($invoiceItemSecond->quantity);
});

test('successfully receive item in invoice', function (): void {
    $invoiceItemFirst = createInvoiceItem($this->invoice);
    $invoiceItemSecond = createInvoiceItem($this->invoice);

    $findInvoiceItemById = $this->invoiceService->refresh()
        ->getItem(GetInvoiceItemData::from(['invoiceItemId' => $invoiceItemFirst->getKey()]));

    expect($findInvoiceItemById->getKey())->toBe($invoiceItemFirst->getKey());

    $findInvoiceItemByTitle = $this->invoiceService->refresh()
        ->getItem(GetInvoiceItemData::from([InvoiceDictionary::FIELD_TITLE => $invoiceItemSecond->title]));

    expect($findInvoiceItemByTitle->getKey())->toBe($invoiceItemSecond->getKey());
});
test('should throw an error when receiving invoice item if the wrong item ID in invoice ', function (): void {
    $this->invoiceService->getItem(GetInvoiceItemData::from(['invoiceItemId' => Str::uuid()->toString()]));
})
    ->throws(InvoiceItemNotFound::class);
test('should throw an error when receiving invoice item if the wrong item title in invoice ', function (): void {
    $this->invoiceService->getItem(GetInvoiceItemData::from([InvoiceDictionary::FIELD_TITLE => Str::random()]));
})
    ->throws(InvoiceItemNotFound::class);

test('successfully add item to the invoice', function (): void {
    $data = CreateInvoiceItemData::from(makeInvoiceItemData());

    $invoiceItem = $this->invoiceService->addItem($data);

    $invoiceItemList = $this->invoiceService->refresh()->getItemList();
    /** @var InvoiceItem $findInvoiceItem */
    $findInvoiceItem = $invoiceItemList
        ->firstWhere(static fn (InvoiceItem $item) => $item->getKey() === $invoiceItem->getKey());

    expect($invoiceItemList)->toHaveCount(1)
        ->and($findInvoiceItem->getKey())->toBe($invoiceItem->getKey())
        ->and($findInvoiceItem->title)->toBe($data->title)
        ->and($findInvoiceItem->annotation)->toBe($data->annotation)
        ->and($findInvoiceItem->price)->toBe($data->price)
        ->and($findInvoiceItem->currency)->toBe($data->currency)
        ->and($findInvoiceItem->discount)->toBe($data->discount)
        ->and($findInvoiceItem->quantity)->toBe($data->quantity);
});
test('should throw an error when adding a item to a non-editable invoice', function (): void {
    $this->invoice->forceFill([
        InvoiceDictionary::FIELD_STATUS => fake()->randomElement(InvoiceStatusEnum::disableChange()),
    ])->save();
    $this->invoiceService->refresh();

    $this->invoiceService->addItem(CreateInvoiceItemData::from(makeInvoiceItemData()));
})
    ->throws(InvoiceDisableChange::class);

test('successfully get invoice item service and test he methods ---> Moved to InvoiceItemServiceTest', function (): void {
    $this->invoiceService->item(createInvoiceItem($this->invoice));

    expect(true)->toBeTrue();
});

test('successfully delete item list byId in invoice', function (): void {
    $invoiceItemFirst = createInvoiceItem($this->invoice);
    $invoiceItemSecond = createInvoiceItem($this->invoice);
    $invoiceItemThird = createInvoiceItem($this->invoice);

    $this->invoiceService->deleteItemList(DeleteInvoiceItemListData::from([
        'itemIdList' => [$invoiceItemFirst->getKey(), $invoiceItemSecond->getKey()],
    ]), refresh: true);

    $invoiceItemList = $this->invoiceService->getItemList();
    /** @var InvoiceItem $findInvoiceItemThird */
    $findInvoiceItemThird = $invoiceItemList->first();

    expect($invoiceItemList)->toHaveCount(1)
        ->and($findInvoiceItemThird->getKey())->toBe($invoiceItemThird->getKey());
});
test('should throw an error when deleting item list byId to a non-editable invoice', function (): void {
    $this->invoice->forceFill([
        InvoiceDictionary::FIELD_STATUS => fake()->randomElement(InvoiceStatusEnum::disableChange()),
    ])->save();
    $this->invoiceService->refresh();

    $invoiceItemFirst = createInvoiceItem($this->invoice);

    $this->invoiceService->deleteItemList(DeleteInvoiceItemListData::from([
        'itemIdList' => [$invoiceItemFirst->getKey()],
    ]), refresh: true);
})
    ->throws(InvoiceDisableChange::class);

test('successfully clean item list in invoice', function (): void {
    createInvoiceItem($this->invoice);
    createInvoiceItem($this->invoice);

    $this->invoiceService->clearItemList(refresh: true);

    $invoiceItemList = $this->invoiceService->getItemList();

    expect($invoiceItemList)->toHaveCount(0);
});
test('should throw an error when clearing item list to a non-editable invoice', function (): void {
    createInvoiceItem($this->invoice);

    $this->invoice->forceFill([
        InvoiceDictionary::FIELD_STATUS => fake()->randomElement(InvoiceStatusEnum::disableChange()),
    ])->save();
    $this->invoiceService->refresh();

    $this->invoiceService->clearItemList();
})
    ->throws(InvoiceDisableChange::class);

// ---

/** @return array<Invoice, object<Collection<InvoiceItem>>> */
function createFullInvoice(
    int $itemCount = 2,
): array {
    $invoice = createInvoice();

    $source = (object) ['itemList' => collect()];

    for ($i = 0; $i < $itemCount; ++$i) {
        $invoiceItem = createInvoiceItem($invoice);
        $source->itemList->add($invoiceItem);
    }

    return [$invoice->fresh(), $source];
}

function makeInvoiceData(array $attributes = []): array
{
    return [
        InvoiceDictionary::FIELD_TYPE => Arr::get($attributes, InvoiceDictionary::FIELD_TYPE, fake()->randomElement(InvoiceTypeEnum::cases())),

        InvoiceDictionary::FIELD_TITLE => Arr::get($attributes, InvoiceDictionary::FIELD_TITLE, fake()->sentence),
        InvoiceDictionary::FIELD_DESCRIPTION => Arr::get($attributes, InvoiceDictionary::FIELD_DESCRIPTION, fake()->text),
    ];
}

function createInvoice(array $attributes = []): Invoice
{
    return Invoice::factory()->create(makeInvoiceData($attributes))->fresh();
}

function makeInvoiceItemData(array $attributes = []): array
{
    return [
        InvoiceItemDictionary::FIELD_TITLE => Arr::get($attributes, InvoiceItemDictionary::FIELD_TITLE, fake()->sentence),
        InvoiceItemDictionary::FIELD_ANNOTATION => Arr::get($attributes, InvoiceItemDictionary::FIELD_ANNOTATION, fake()->sentence),

        InvoiceItemDictionary::FIELD_PRICE => random_int(500, 2500),
        InvoiceItemDictionary::FIELD_DISCOUNT => random_int(0, 1000),
        InvoiceItemDictionary::FIELD_QUANTITY => random_int(1, 10),
    ];
}
function createInvoiceItem(Invoice $invoice, array $attributes = []): InvoiceItem
{
    return $invoice->itemList()->create(makeInvoiceItemData($attributes));
}
