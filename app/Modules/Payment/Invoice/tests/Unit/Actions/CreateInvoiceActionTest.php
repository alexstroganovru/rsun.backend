<?php

declare(strict_types=1);

use Payment\Invoice\Module\Actions\CreateInvoiceAction;
use Payment\Invoice\Module\Data\Invoice\CreateInvoiceData;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-payment', 'module-invoice');

test('successfully create new invoice', function (): void {
    $data = CreateInvoiceData::from(makeInvoiceData());

    $invoice = (new CreateInvoiceAction($data))->handle();

    expect($invoice->type)->toBe($data->type)
        ->and($invoice->title)->toBe($data->title)
        ->and($invoice->description)->toBe($data->description);
});
