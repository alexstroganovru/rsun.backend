<?php

declare(strict_types=1);

use Shop\Discount\Module\Enums\DiscountTypeEnum;
use Shop\Discount\Module\Exceptions\Rule\Discount\DiscountExpired;
use Shop\Discount\Module\Exceptions\Rule\Discount\DiscountLimitHasEnded;
use Shop\Discount\Module\Exceptions\Rule\Discount\DiscountNotStarted;
use Shop\Discount\Module\Services\DiscountManager;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-shop', 'module-discount');

test('successfully calculate total applied value discount byType - DiscountTypeEnum::PERCENTAGE', function (): void {
    collect([
        ['amount' => 100, 'sale' => 10, 'appliedValue' => 10],
        ['amount' => 1000, 'sale' => 30, 'appliedValue' => 300],
        ['amount' => 50, 'sale' => 50, 'appliedValue' => 25],
    ])
        ->each(
            static fn ($item) => expect(
                DiscountManager::service(createDiscount(makeDiscountData([
                    'type' => DiscountTypeEnum::PERCENTAGE,
                    'value' => $item['sale'],
                ])))->calculateTotalApplied($item['amount'])
            )->toBe($item['appliedValue'])
        );

    // ---

    $discountFirst = createDiscount(makeDiscountData(['type' => DiscountTypeEnum::PERCENTAGE]));
    $amountFirst = random_int(100, 100000);
    $appliedValueFirst = (int) (round($amountFirst * ($discountFirst->value / 100)));

    expect(DiscountManager::service($discountFirst)->calculateTotalApplied($amountFirst))->toBe($appliedValueFirst);
});

test('successfully calculate total applied value discount byType - DiscountTypeEnum::FIXED_AMOUNT', function (): void {
    $discount = createDiscount(makeDiscountData(['type' => DiscountTypeEnum::FIXED_AMOUNT]));

    expect(DiscountManager::service($discount)->calculateTotalApplied())->toBe($discount->value);
});

// ---

test('should throw an error when calculating discount if it limit has ended', function (): void {
    $discount = createDiscount();
    $discount->update(['limit' => 0]);

    DiscountManager::service($discount)->calculateTotalApplied();
})
    ->throws(DiscountLimitHasEnded::class);
test('should throw an error when calculating discount if it did not started', function (): void {
    $discount = createDiscount();
    $discount->update(['start_at' => now()->addDays(5)]);

    DiscountManager::service($discount)->calculateTotalApplied();
})
    ->throws(DiscountNotStarted::class);
test('should throw an error when calculating discount if it expired in basket', function (): void {
    $discount = createDiscount();
    $discount->update(['end_at' => now()->subDays(5)]);

    DiscountManager::service($discount)->calculateTotalApplied();
})
    ->throws(DiscountExpired::class);
