<?php

declare(strict_types=1);

use Warehouse\Default\Module\Actions\Warehouse\ChangeStatusWarehouseAction;
use Warehouse\Default\Module\Data\Warehouse\ChangeStatusWarehouseData;
use Warehouse\Default\Module\Dictionaries\WarehouseDictionary;
use Warehouse\Default\Module\Entities\Warehouse;
use Warehouse\Default\Module\Enums\WarehouseStatusEnum;
use Warehouse\Default\Module\Exceptions\Entity\Warehouse\WarehouseNotChangeStatus;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-warehouse', 'module-warehouse');

beforeEach(function (): void {
    $this->warehouseEntity = createWarehouse();
});

test('should throw an error when trying to change warehouse status to New', function (): void {
    $status = WarehouseStatusEnum::NEW;

    $this->warehouseEntity->forceFill([WarehouseDictionary::FIELD_STATUS => WarehouseStatusEnum::OFFLINE])->save();

    (new ChangeStatusWarehouseAction($this->warehouseEntity, ChangeStatusWarehouseData::from(['status' => $status])))->handle();
})
    ->throws(WarehouseNotChangeStatus::class);

test('successfully change warehouse status to Online', function (): void {
    $status = WarehouseStatusEnum::ONLINE;

    (new ChangeStatusWarehouseAction($this->warehouseEntity, ChangeStatusWarehouseData::from(['status' => $status])))->handle();

    /** @var Warehouse $findWarehouse */
    $findWarehouse = $this->warehouseEntity->fresh();

    expect($findWarehouse->{WarehouseDictionary::FIELD_STATUS})->toBe($status);
});

test('successfully change warehouse status to Offline', function (): void {
    $status = WarehouseStatusEnum::OFFLINE;

    (new ChangeStatusWarehouseAction($this->warehouseEntity, ChangeStatusWarehouseData::from(['status' => $status])))->handle();

    /** @var Warehouse $findWarehouse */
    $findWarehouse = $this->warehouseEntity->fresh();

    expect($findWarehouse->{WarehouseDictionary::FIELD_STATUS})->toBe($status);
});
