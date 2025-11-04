<?php

declare(strict_types=1);

use Shop\Order\Module\Actions\CreateOrderAction;
use Shop\Order\Module\Data\Order\CreateOrderData;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-shop', 'module-order');

test('successfully create new order', function (): void {
    $data = CreateOrderData::from(makeOrderData());

    $order = (new CreateOrderAction($data))->handle();

    expect($order->exists)->toBeTrue()
        ->and($order->contact->phone)->toBe($data->contact->phone)
        ->and($order->contact->email)->toBe($data->contact->email)
        ->and($order->contact->firstname)->toBe($data->contact->firstname)
        ->and($order->contact->lastname)->toBe($data->contact->lastname)
        ->and($order->invoiceList)->toHaveCount(1);

    $invoice = $order->invoiceList->first();

    expect($invoice->exists)->toBeTrue()
        ->and($invoice->type)->toBe($data->invoice->type)
        ->and($invoice->title)->toBe($data->invoice->title);
});
