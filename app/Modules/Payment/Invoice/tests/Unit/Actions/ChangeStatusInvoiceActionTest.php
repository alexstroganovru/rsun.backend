<?php

declare(strict_types=1);

use Payment\Invoice\Module\Actions\ChangeStatusInvoiceAction;
use Payment\Invoice\Module\Data\Invoice\ChangeStatusInvoiceData;
use Payment\Invoice\Module\Dictionaries\InvoiceDictionary;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Enums\InvoiceStatusEnum;
use Payment\Invoice\Module\Exceptions\Entity\Invoice\InvoiceDisabledChangeStatus;
use Payment\Invoice\Module\Exceptions\Entity\Invoice\InvoiceNotChangeStatus;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-payment', 'module-invoice');

beforeEach(function (): void {
    $this->invoiceEntity = createInvoice();
});

test('should throw an error when trying to change invoice status to New', function (): void {
    $status = InvoiceStatusEnum::NEW;

    $this->invoiceEntity->forceFill([InvoiceDictionary::FIELD_STATUS => InvoiceStatusEnum::NOT_PAID])->save();

    (new ChangeStatusInvoiceAction($this->invoiceEntity, ChangeStatusInvoiceData::from(['status' => $status])))->handle();
})
    ->throws(InvoiceNotChangeStatus::class);

test('should throw an error when trying to disable change invoice status when status Paid', function (): void {
    $status = InvoiceStatusEnum::NOT_PAID;

    $this->invoiceEntity->forceFill([InvoiceDictionary::FIELD_STATUS => InvoiceStatusEnum::PAID])->save();

    (new ChangeStatusInvoiceAction($this->invoiceEntity, ChangeStatusInvoiceData::from(['status' => $status])))->handle();
})
    ->throws(InvoiceDisabledChangeStatus::class);

test('successfully change invoice status to Paid', function (): void {
    $status = InvoiceStatusEnum::PAID;

    (new ChangeStatusInvoiceAction($this->invoiceEntity, ChangeStatusInvoiceData::from(['status' => $status])))->handle();

    /** @var Invoice $findInvoice */
    $findInvoice = $this->invoiceEntity->fresh();

    expect($findInvoice->{InvoiceDictionary::FIELD_STATUS})->toBe($status);
});

test('successfully change invoice status to Not paid', function (): void {
    $status = InvoiceStatusEnum::NOT_PAID;

    (new ChangeStatusInvoiceAction($this->invoiceEntity, ChangeStatusInvoiceData::from(['status' => $status])))->handle();

    /** @var Invoice $findInvoice */
    $findInvoice = $this->invoiceEntity->fresh();

    expect($findInvoice->{InvoiceDictionary::FIELD_STATUS})->toBe($status);
});
