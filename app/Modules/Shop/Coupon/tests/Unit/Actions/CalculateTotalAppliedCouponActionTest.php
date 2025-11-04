<?php

declare(strict_types=1);

use Shop\Coupon\Module\Enums\CouponTypeEnum;
use Shop\Coupon\Module\Exceptions\Rule\Coupon\CouponExpired;
use Shop\Coupon\Module\Exceptions\Rule\Coupon\CouponLimitHasEnded;
use Shop\Coupon\Module\Exceptions\Rule\Coupon\CouponNotStarted;
use Shop\Coupon\Module\Services\CouponManager;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-shop', 'module-coupon');

test('successfully calculate total applied value coupon byType - CouponTypeEnum::PERCENTAGE', function (): void {
    collect([
        ['amount' => 100, 'sale' => 10, 'appliedValue' => 10],
        ['amount' => 1000, 'sale' => 30, 'appliedValue' => 300],
        ['amount' => 50, 'sale' => 50, 'appliedValue' => 25],
    ])
        ->each(
            static fn ($item) => expect(
                CouponManager::service(createCoupon(makeCouponData([
                    'type' => CouponTypeEnum::PERCENTAGE,
                    'value' => $item['sale'],
                ])))->calculateTotalApplied($item['amount'])
            )->toBe($item['appliedValue'])
        );

    // ---

    $couponFirst = createCoupon(makeCouponData(['type' => CouponTypeEnum::PERCENTAGE]));
    $amountFirst = random_int(100, 100000);
    $appliedValueFirst = (int) (round($amountFirst * ($couponFirst->value / 100)));

    expect(CouponManager::service($couponFirst)->calculateTotalApplied($amountFirst))->toBe($appliedValueFirst);
});

test('successfully calculate total applied value coupon byType - CouponTypeEnum::FIXED_AMOUNT', function (): void {
    $coupon = createCoupon(makeCouponData(['type' => CouponTypeEnum::FIXED_AMOUNT]));

    expect(CouponManager::service($coupon)->calculateTotalApplied())->toBe($coupon->value);
});

// ---

test('should throw an error when calculating coupon if it limit has ended', function (): void {
    $coupon = createCoupon();
    $coupon->update(['limit' => 0]);

    CouponManager::service($coupon)->calculateTotalApplied();
})
    ->throws(CouponLimitHasEnded::class);
test('should throw an error when applying a coupon if it did not started', function (): void {
    $coupon = createCoupon();
    $coupon->update(['start_at' => now()->addDays(5)]);

    CouponManager::service($coupon)->calculateTotalApplied();
})
    ->throws(CouponNotStarted::class);
test('should throw an error when applying a coupon if it expired', function (): void {
    $coupon = createCoupon();
    $coupon->update(['end_at' => now()->subDays(5)]);

    CouponManager::service($coupon)->calculateTotalApplied();
})
    ->throws(CouponExpired::class);
