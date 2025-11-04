<?php

declare(strict_types=1);

use Warehouse\Default\Module\Data\Warehouse\ChangeStatusWarehouseData;
use Warehouse\Default\Module\Data\Warehouse\UpdateWarehouseData;
use Warehouse\Default\Module\Dictionaries\WarehouseDictionary;
use Warehouse\Default\Module\Entities\Warehouse;
use Warehouse\Default\Module\Enums\WarehouseStatusEnum;
use Warehouse\Default\Module\Services\WarehouseManager;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-warehouse', 'module-warehouse');

beforeEach(function (): void {
    $this->warehouse = createWarehouse();

    $this->warehouseService = WarehouseManager::service($this->warehouse);
});

test('successfully update warehouse', function (): void {
    $data = UpdateWarehouseData::from(makeWarehouseData());

    $this->warehouseService->update($data, refresh: true);

    $findWarehouse = $this->warehouseService->get();

    expect($findWarehouse->title)->toBe($data->title);
});

test('successfully delete warehouse', function (): void {
    $this->warehouseService->delete();

    $existsWarehouse = Warehouse::query()->whereKey($this->warehouse->getKey())->exists();

    expect($existsWarehouse)->toBeFalse();
});

test('successfully change status warehouse ---> Moved to ChangeStatusWarehouseActionTest', function (): void {
    $this->warehouseService
        ->changeStatus(ChangeStatusWarehouseData::from(['status' => WarehouseStatusEnum::ONLINE]));

    expect(true)->toBeTrue();
});

// ---

function makeWarehouseData(array $attributes = []): array
{
    return [
        WarehouseDictionary::FIELD_TITLE => Arr::get($attributes, WarehouseDictionary::FIELD_TITLE, fake()->unique()->word),
    ];
}

function createWarehouse(array $attributes = []): Warehouse
{
    return Warehouse::factory()->create($attributes)->fresh();
}
