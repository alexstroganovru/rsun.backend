<?php

declare(strict_types=1);

use Shop\Product\Module\Actions\ChangeStatusProductAction;
use Shop\Product\Module\Data\Product\ChangeStatusProductData;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Enums\ProductStatusEnum;
use Shop\Product\Module\Exceptions\Entity\Product\ProductNotChangeStatus;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-shop', 'module-product');

beforeEach(function (): void {
    $this->productEntity = createProduct();
});

test('should throw an error when trying to change product status to New', function (): void {
    $status = ProductStatusEnum::NEW;

    $this->productEntity->forceFill([ProductDictionary::FIELD_STATUS => ProductStatusEnum::OFFLINE])->save();

    (new ChangeStatusProductAction($this->productEntity, ChangeStatusProductData::from(['status' => $status])))->handle();
})
    ->throws(ProductNotChangeStatus::class);

test('successfully change product status to Online', function (): void {
    $status = ProductStatusEnum::ONLINE;

    (new ChangeStatusProductAction($this->productEntity, ChangeStatusProductData::from(['status' => $status])))->handle();

    /** @var Product $findProduct */
    $findProduct = $this->productEntity->fresh();

    expect($findProduct->{ProductDictionary::FIELD_STATUS})->toBe($status);
});

test('successfully change product status to Offline', function (): void {
    $status = ProductStatusEnum::OFFLINE;

    (new ChangeStatusProductAction($this->productEntity, ChangeStatusProductData::from(['status' => $status])))->handle();

    /** @var Product $findProduct */
    $findProduct = $this->productEntity->fresh();

    expect($findProduct->{ProductDictionary::FIELD_STATUS})->toBe($status);
});
