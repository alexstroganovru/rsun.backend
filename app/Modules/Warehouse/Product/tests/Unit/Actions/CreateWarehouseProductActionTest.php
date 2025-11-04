<?php

declare(strict_types=1);

use Warehouse\Default\Module\Dictionaries\WarehouseDictionary;
use Warehouse\Product\Module\Actions\CreateWarehouseProductAction;
use Warehouse\Product\Module\Data\WarehouseProduct\CreateWarehouseProductData;
use Warehouse\Product\Module\Dictionaries\WarehouseProductDictionary;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-warehouse', 'module-warehouse-product');

test('successfully create new warehouse product', function (): void {
    $warehouse = createWarehouse();
    $data = CreateWarehouseProductData::from(makeWarehouseProductData());

    $warehouseProduct = (new CreateWarehouseProductAction($warehouse, $data))->handle();

    expect($warehouseProduct->identifier)->toBe($data->identifier)
        ->and($warehouseProduct->title)->toBe($data->title);
});

test('successfully create new children warehouse product', function (): void {
    $warehouse = createWarehouse();
    $parentWarehouseProduct = createWarehouseProduct([WarehouseDictionary::FIELD_RELATION_ID => $warehouse->getKey()]);
    $data = CreateWarehouseProductData::from(makeWarehouseProductData([
        WarehouseProductDictionary::FIELD_PARENT_ID => $parentWarehouseProduct->getKey(),
    ]));

    $warehouseProduct = (new CreateWarehouseProductAction($warehouse, $data))->handle();

    expect($warehouseProduct->getParentKey())->toBe($data->parent_id);
});
