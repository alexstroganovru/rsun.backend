<?php

declare(strict_types=1);

use Project\Product\Module\Actions\ChangeStatusProjectProductAction;
use Project\Product\Module\Data\ProjectProduct\ChangeStatusProjectProductData;
use Project\Product\Module\Dictionaries\ProjectProductDictionary;
use Project\Product\Module\Entities\ProjectProduct;
use Project\Product\Module\Enums\ProjectProductStatusEnum;
use Project\Product\Module\Exceptions\Entity\ProjectProduct\ProjectProductNotChangeStatus;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-project', 'module-project-product');

beforeEach(function (): void {
    $this->projectEntity = createProject();

    $this->projectProductEntity = createProjectProduct($this->projectEntity);
});

test('should throw an error when trying to change project product status to New', function (): void {
    $status = ProjectProductStatusEnum::NEW;

    $this->projectProductEntity->forceFill([ProjectProductDictionary::FIELD_STATUS => ProjectProductStatusEnum::OFFLINE])->save();

    (new ChangeStatusProjectProductAction(
        $this->projectEntity,
        $this->projectProductEntity,
        ChangeStatusProjectProductData::from(['status' => $status])
    ))->handle();
})
    ->throws(ProjectProductNotChangeStatus::class);

test('successfully change project product status to Online', function (): void {
    $status = ProjectProductStatusEnum::ONLINE;

    (new ChangeStatusProjectProductAction(
        $this->projectEntity,
        $this->projectProductEntity,
        ChangeStatusProjectProductData::from(['status' => $status])
    ))->handle();

    /** @var ProjectProduct $findProjectProduct */
    $findProjectProduct = $this->projectProductEntity->fresh();

    expect($findProjectProduct->{ProjectProductDictionary::FIELD_STATUS})->toBe($status);
});

test('successfully change project product status to Offline', function (): void {
    $status = ProjectProductStatusEnum::OFFLINE;

    (new ChangeStatusProjectProductAction(
        $this->projectEntity,
        $this->projectProductEntity,
        ChangeStatusProjectProductData::from(['status' => $status])
    ))->handle();

    /** @var ProjectProduct $findProjectProduct */
    $findProjectProduct = $this->projectProductEntity->fresh();

    expect($findProjectProduct->{ProjectProductDictionary::FIELD_STATUS})->toBe($status);
});
