<?php

declare(strict_types=1);

use Warehouse\Default\Module\Dictionaries\WarehouseDictionary;
use Warehouse\Product\Module\Data\WarehouseProduct\ChangeStatusWarehouseProductData;
use Warehouse\Product\Module\Data\WarehouseProduct\UpdateWarehouseProductData;
use Warehouse\Product\Module\Dictionaries\WarehouseProductDictionary;
use Warehouse\Product\Module\Entities\WarehouseProduct;
use Warehouse\Product\Module\Enums\WarehouseProductStatusEnum;
use Warehouse\Product\Module\Services\WarehouseProductManager;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-warehouse', 'module-warehouse-product');

beforeEach(function (): void {
    $this->warehouse = createWarehouse();
    $this->warehouseProduct = createWarehouseProduct([WarehouseDictionary::FIELD_RELATION_ID => $this->warehouse->getKey()]);

    $this->warehouseProductService = WarehouseProductManager::service($this->warehouse, $this->warehouseProduct);
});

test('successfully update warehouse product', function (): void {
    $data = UpdateWarehouseProductData::from(makeWarehouseProductData());

    $this->warehouseProductService->update($data, refresh: true);

    $findWarehouseProduct = $this->warehouseProductService->get();

    expect($findWarehouseProduct->identifier)->toBe($data->identifier)
        ->and($findWarehouseProduct->title)->toBe($data->title);
});

test('successfully delete warehouse product', function (): void {
    $this->warehouseProductService->delete();

    $existsWarehouseProduct = WarehouseProduct::query()->whereKey($this->warehouseProduct->getKey())->exists();

    expect($existsWarehouseProduct)->toBeFalse();
});

test('successfully change status warehouse product ---> Moved to ChangeStatusWarehouseProductActionTest', function (): void {
    $this->warehouseProductService
        ->changeStatus(ChangeStatusWarehouseProductData::from(['status' => WarehouseProductStatusEnum::ONLINE]));

    expect(true)->toBeTrue();
});

// ---

function makeWarehouseProductData(array $attributes = []): array
{
    return [
        WarehouseProductDictionary::FIELD_IDENTIFIER => Arr::get($attributes, WarehouseProductDictionary::FIELD_IDENTIFIER, Str::random(10)),

        WarehouseProductDictionary::FIELD_TITLE => Arr::get(
            $attributes,
            WarehouseProductDictionary::FIELD_TITLE,
            fake()->unique()->word
        ),

        WarehouseProductDictionary::FIELD_PARENT_ID => Arr::get($attributes, WarehouseProductDictionary::FIELD_PARENT_ID),

        WarehouseDictionary::FIELD_RELATION_ID => Arr::get($attributes, WarehouseDictionary::FIELD_RELATION_ID),
    ];
}

function createWarehouseProduct(array $attributes = []): WarehouseProduct
{
    $warehouseId = Arr::get($attributes, WarehouseDictionary::FIELD_RELATION_ID);
    unset($attributes[WarehouseDictionary::FIELD_RELATION_ID]);

    $warehouseProduct = WarehouseProduct::factory()->create($attributes)->fresh();

    $warehouseId !== null && $warehouseProduct->forceFill([WarehouseDictionary::FIELD_RELATION_ID => $warehouseId])->save();

    return $warehouseProduct;
}
