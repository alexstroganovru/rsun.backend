<?php

declare(strict_types=1);

use Payment\Invoice\Module\Data\InvoiceItem\UpdateInvoiceItemData;
use Payment\Invoice\Module\Dictionaries\InvoiceDictionary;
use Payment\Invoice\Module\Enums\InvoiceStatusEnum;
use Payment\Invoice\Module\Exceptions\Rule\Invoice\InvoiceDisableChange;
use Payment\Invoice\Module\Services\InvoiceManager;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-payment', 'module-invoice');

beforeEach(function (): void {
    $this->invoice = createInvoice();
    $this->invoiceItem = createInvoiceItem($this->invoice);

    $this->invocieItemService = InvoiceManager::service($this->invoice)->item($this->invoiceItem);
});

test('successfully update invoice item', function (): void {
    $data = UpdateInvoiceItemData::from(makeInvoiceItemData());

    $this->invocieItemService->update($data, refresh: true);

    $findInvoiceItem = $this->invocieItemService->get();

    expect($findInvoiceItem !== null)->toBeTrue()
        ->and($findInvoiceItem->title)->toBe($data->title)
        ->and($findInvoiceItem->annotation)->toBe($data->annotation)
        ->and($findInvoiceItem->price)->toBe($data->price)
        ->and($findInvoiceItem->currency)->toBe($data->currency)
        ->and($findInvoiceItem->discount)->toBe($data->discount)
        ->and($findInvoiceItem->quantity)->toBe($data->quantity);
});
test('should throw an error when updating item from invoice status not available', function (): void {
    $this->invoice->forceFill([
        InvoiceDictionary::FIELD_STATUS => fake()->randomElement(InvoiceStatusEnum::disableChange()),
    ])->save();
    $this->invocieItemService->refresh();

    $this->invocieItemService->update(UpdateInvoiceItemData::from(makeInvoiceItemData()));
})
    ->throws(InvoiceDisableChange::class);

test('successfully delete invoice item', function (): void {
    $this->invocieItemService->delete();

    $existsInvoiceItem = $this->invoice->itemList()->whereKey($this->invoiceItem->getKey())->exists();

    expect($existsInvoiceItem)->toBeFalse();
});
test('should throw an error when deleting item from invoice status not available', function (): void {
    $this->invoice->forceFill([
        InvoiceDictionary::FIELD_STATUS => fake()->randomElement(InvoiceStatusEnum::disableChange()),
    ])->save();
    $this->invocieItemService->refresh();

    $this->invocieItemService->delete();
})
    ->throws(InvoiceDisableChange::class);
