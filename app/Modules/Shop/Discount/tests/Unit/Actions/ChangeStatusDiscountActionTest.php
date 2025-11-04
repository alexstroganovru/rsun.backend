<?php

declare(strict_types=1);

use Shop\Discount\Module\Actions\ChangeStatusDiscountAction;
use Shop\Discount\Module\Data\Discount\ChangeStatusDiscountData;
use Shop\Discount\Module\Dictionaries\DiscountDictionary;
use Shop\Discount\Module\Entities\Discount;
use Shop\Discount\Module\Enums\DiscountStatusEnum;
use Shop\Discount\Module\Exceptions\Entity\Discount\DiscountNotChangeStatus;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-shop', 'module-discount');

beforeEach(function (): void {
    $this->discountEntity = createDiscount();
});

test('should throw an error when trying to change discount status to New', function (): void {
    $status = DiscountStatusEnum::NEW;

    $this->discountEntity->forceFill([DiscountDictionary::FIELD_STATUS => DiscountStatusEnum::OFFLINE])->save();

    (new ChangeStatusDiscountAction($this->discountEntity, ChangeStatusDiscountData::from(['status' => $status])))->handle();
})
    ->throws(DiscountNotChangeStatus::class);

test('successfully change discount status to Online', function (): void {
    $status = DiscountStatusEnum::ONLINE;

    (new ChangeStatusDiscountAction($this->discountEntity, ChangeStatusDiscountData::from(['status' => $status])))->handle();

    /** @var Discount $findDiscount */
    $findDiscount = $this->discountEntity->fresh();

    expect($findDiscount->{DiscountDictionary::FIELD_STATUS})->toBe($status);
});

test('successfully change discount status to Offline', function (): void {
    $status = DiscountStatusEnum::OFFLINE;

    (new ChangeStatusDiscountAction($this->discountEntity, ChangeStatusDiscountData::from(['status' => $status])))->handle();

    /** @var Discount $findDiscount */
    $findDiscount = $this->discountEntity->fresh();

    expect($findDiscount->{DiscountDictionary::FIELD_STATUS})->toBe($status);
});
