<?php

declare(strict_types=1);

use Warehouse\Default\Module\Actions\Warehouse\CreateWarehouseAction;
use Warehouse\Default\Module\Data\Warehouse\CreateWarehouseData;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-warehouse', 'module-warehouse');

test('successfully create new warehouse', function (): void {
    $data = CreateWarehouseData::from(makeWarehouseData());

    $warehouse = (new CreateWarehouseAction($data))->handle();

    expect($warehouse->title)->toBe($data->title);
});
