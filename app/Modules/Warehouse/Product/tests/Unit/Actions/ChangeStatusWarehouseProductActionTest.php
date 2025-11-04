<?php

declare(strict_types=1);

use Warehouse\Default\Module\Dictionaries\WarehouseDictionary;
use Warehouse\Product\Module\Actions\ChangeStatusWarehouseProductAction;
use Warehouse\Product\Module\Data\WarehouseProduct\ChangeStatusWarehouseProductData;
use Warehouse\Product\Module\Dictionaries\WarehouseProductDictionary;
use Warehouse\Product\Module\Entities\WarehouseProduct;
use Warehouse\Product\Module\Enums\WarehouseProductStatusEnum;
use Warehouse\Product\Module\Exceptions\Entity\WarehouseProduct\WarehouseProductNotChangeStatus;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-warehouse', 'module-warehouse-product');

beforeEach(function (): void {
    $this->warehouseEntity = createWarehouse();

    $this->warehouseProductEntity = createWarehouseProduct([
        WarehouseDictionary::FIELD_RELATION_ID => $this->warehouseEntity->getKey(),
    ]);
});

test('should throw an error when trying to change warehouse product status to New', function (): void {
    $status = WarehouseProductStatusEnum::NEW;

    $this->warehouseProductEntity->forceFill([WarehouseProductDictionary::FIELD_STATUS => WarehouseProductStatusEnum::OFFLINE])->save();

    (new ChangeStatusWarehouseProductAction(
        $this->warehouseEntity,
        $this->warehouseProductEntity,
        ChangeStatusWarehouseProductData::from(['status' => $status])
    ))->handle();
})
    ->throws(WarehouseProductNotChangeStatus::class);

test('successfully change warehouse product status to Online', function (): void {
    $status = WarehouseProductStatusEnum::ONLINE;

    (new ChangeStatusWarehouseProductAction(
        $this->warehouseEntity,
        $this->warehouseProductEntity,
        ChangeStatusWarehouseProductData::from(['status' => $status])
    ))->handle();

    /** @var WarehouseProduct $findWarehouseProduct */
    $findWarehouseProduct = $this->warehouseProductEntity->fresh();

    expect($findWarehouseProduct->{WarehouseProductDictionary::FIELD_STATUS})->toBe($status);
});

test('successfully change warehouse product status to Offline', function (): void {
    $status = WarehouseProductStatusEnum::OFFLINE;

    (new ChangeStatusWarehouseProductAction(
        $this->warehouseEntity,
        $this->warehouseProductEntity,
        ChangeStatusWarehouseProductData::from(['status' => $status])
    ))->handle();

    /** @var WarehouseProduct $findWarehouseProduct */
    $findWarehouseProduct = $this->warehouseProductEntity->fresh();

    expect($findWarehouseProduct->{WarehouseProductDictionary::FIELD_STATUS})->toBe($status);
});
