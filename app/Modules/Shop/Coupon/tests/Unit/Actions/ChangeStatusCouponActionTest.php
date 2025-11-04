<?php

declare(strict_types=1);

use Shop\Coupon\Module\Actions\ChangeStatusCouponAction;
use Shop\Coupon\Module\Data\Coupon\ChangeStatusCouponData;
use Shop\Coupon\Module\Dictionaries\CouponDictionary;
use Shop\Coupon\Module\Entities\Coupon;
use Shop\Coupon\Module\Enums\CouponStatusEnum;
use Shop\Coupon\Module\Exceptions\Entity\Coupon\CouponNotChangeStatus;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-shop', 'module-coupon');

beforeEach(function (): void {
    $this->couponEntity = createCoupon();
});

test('should throw an error when trying to change coupon status to New', function (): void {
    $status = CouponStatusEnum::NEW;

    $this->couponEntity->forceFill([CouponDictionary::FIELD_STATUS => CouponStatusEnum::OFFLINE])->save();

    (new ChangeStatusCouponAction($this->couponEntity, ChangeStatusCouponData::from(['status' => $status])))->handle();
})
    ->throws(CouponNotChangeStatus::class);

test('successfully change coupon status to Online', function (): void {
    $status = CouponStatusEnum::ONLINE;

    (new ChangeStatusCouponAction($this->couponEntity, ChangeStatusCouponData::from(['status' => $status])))->handle();

    /** @var Coupon $findCoupon */
    $findCoupon = $this->couponEntity->fresh();

    expect($findCoupon->{CouponDictionary::FIELD_STATUS})->toBe($status);
});

test('successfully change coupon status to Offline', function (): void {
    $status = CouponStatusEnum::OFFLINE;

    (new ChangeStatusCouponAction($this->couponEntity, ChangeStatusCouponData::from(['status' => $status])))->handle();

    /** @var Coupon $findCoupon */
    $findCoupon = $this->couponEntity->fresh();

    expect($findCoupon->{CouponDictionary::FIELD_STATUS})->toBe($status);
});
