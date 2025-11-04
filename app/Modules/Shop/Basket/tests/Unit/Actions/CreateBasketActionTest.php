<?php

declare(strict_types=1);

use Shop\Basket\Module\Actions\CreateBasketAction;
use Shop\Basket\Module\Data\Basket\CreateBasketData;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-shop', 'module-basket');

test('successfully create new basket', function (): void {
    $data = CreateBasketData::from(makeBasketData());

    $basket = (new CreateBasketAction($data))->handle();

    expect($basket->exists)->toBeTrue();
});
