<?php

declare(strict_types=1);

use Shop\Brand\Module\Actions\ChangeStatusBrandAction;
use Shop\Brand\Module\Data\Brand\ChangeStatusBrandData;
use Shop\Brand\Module\Dictionaries\BrandDictionary;
use Shop\Brand\Module\Entities\Brand;
use Shop\Brand\Module\Enums\BrandStatusEnum;
use Shop\Brand\Module\Exceptions\Entity\Brand\BrandNotChangeStatus;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-default', 'module-brand');

beforeEach(function (): void {
    $this->brandEntity = createBrand();
});

test('should throw an error when trying to change brand status to New', function (): void {
    $status = BrandStatusEnum::NEW;

    $this->brandEntity->forceFill([BrandDictionary::FIELD_STATUS => BrandStatusEnum::OFFLINE])->save();

    (new ChangeStatusBrandAction($this->brandEntity, ChangeStatusBrandData::from(['status' => $status])))->handle();
})
    ->throws(BrandNotChangeStatus::class);

test('successfully change brand status to Online', function (): void {
    $status = BrandStatusEnum::ONLINE;

    (new ChangeStatusBrandAction($this->brandEntity, ChangeStatusBrandData::from(['status' => $status])))->handle();

    /** @var Brand $findBrand */
    $findBrand = $this->brandEntity->fresh();

    expect($findBrand->{BrandDictionary::FIELD_STATUS})->toBe($status);
});

test('successfully change brand status to Offline', function (): void {
    $status = BrandStatusEnum::OFFLINE;

    (new ChangeStatusBrandAction($this->brandEntity, ChangeStatusBrandData::from(['status' => $status])))->handle();

    /** @var Brand $findBrand */
    $findBrand = $this->brandEntity->fresh();

    expect($findBrand->{BrandDictionary::FIELD_STATUS})->toBe($status);
});
