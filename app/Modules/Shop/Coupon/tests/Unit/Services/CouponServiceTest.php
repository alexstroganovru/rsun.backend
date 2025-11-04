<?php

declare(strict_types=1);

use Illuminate\Support\Str;
use Shop\Coupon\Module\Data\Coupon\ChangeStatusCouponData;
use Shop\Coupon\Module\Data\Coupon\UpdateCouponData;
use Shop\Coupon\Module\Dictionaries\CouponDictionary;
use Shop\Coupon\Module\Entities\Coupon;
use Shop\Coupon\Module\Enums\CouponStatusEnum;
use Shop\Coupon\Module\Enums\CouponTypeEnum;
use Shop\Coupon\Module\Services\CouponManager;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-shop', 'module-coupon');

beforeEach(function (): void {
    $this->coupon = createCoupon();

    $this->couponService = CouponManager::service($this->coupon);
});

test('successfully update coupon', function (): void {
    $data = UpdateCouponData::from(makeCouponData());

    $this->couponService->update($data, refresh: true);

    $findCoupon = $this->couponService->get();

    expect($findCoupon->title)->toBe($data->title)
        ->and($findCoupon->annotation)->toBe($data->annotation)
        ->and($findCoupon->value)->toBe($data->value)
        ->and($findCoupon->limit)->toBe($data->limit)
        ->and($findCoupon->is_multi)->toBe($data->is_multi)
        ->and($findCoupon?->start_at?->format('d-m-Y'))->toBe($data->start_at?->format('d-m-Y'))
        ->and($findCoupon?->end_at?->format('d-m-Y'))->toBe($data->end_at?->format('d-m-Y'));
});

test('successfully delete coupon', function (): void {
    $this->couponService->delete();

    $existsCoupon = Coupon::query()->whereKey($this->coupon->getKey())->exists();

    expect($existsCoupon)->toBeFalse();
});

test('successfully change status coupon ---> Moved to ChangeStatusCouponActionTest', function (): void {
    $this->couponService
        ->changeStatus(ChangeStatusCouponData::from(['status' => CouponStatusEnum::ONLINE]));

    expect(true)->toBeTrue();
});

test('successfully calculate total applied value for coupon ---> Moved to CalculateTotalAppliedCouponActionTest', function (): void {
    $this->couponService->calculateTotalApplied(100);

    expect(true)->toBeTrue();
});

// ---

function makeCouponData(array $attributes = []): array
{
    $type = Arr::get($attributes, CouponDictionary::FIELD_TYPE, fake()->randomElement(CouponTypeEnum::cases()));

    return [
        CouponDictionary::FIELD_TYPE => $type,

        CouponDictionary::FIELD_CODE => now()->format('dmY_His_').str(Str::random(random_int(16, 32)))->slug()->toString(),

        CouponDictionary::FIELD_TITLE => Arr::get($attributes, CouponDictionary::FIELD_TITLE, fake()->sentence(3)),
        CouponDictionary::FIELD_ANNOTATION => Arr::get($attributes, CouponDictionary::FIELD_ANNOTATION, fake()->sentence(8)),

        CouponDictionary::FIELD_VALUE => Arr::get($attributes, CouponDictionary::FIELD_VALUE, static function () use ($type): int {
            if ($type === CouponTypeEnum::PERCENTAGE) {
                return random_int(0, 50);
            }

            if ($type === CouponTypeEnum::FIXED_AMOUNT) {
                return random_int(100, 1000);
            }

            return random_int(1, 500);
        }),

        CouponDictionary::FIELD_LIMIT => Arr::get($attributes, CouponDictionary::FIELD_LIMIT, random_int(-1, 1000)),

        CouponDictionary::FIELD_IS_MULTI => (bool) random_int(0, 1),

        CouponDictionary::FIELD_START_AT => (bool) random_int(0, 1) ? now()->subDays(random_int(1, 100)) : null,
        CouponDictionary::FIELD_END_AT => (bool) random_int(0, 1) ? now()->addDays(random_int(1, 100)) : null,
    ];
}

function createCoupon(array $attributes = []): Coupon
{
    return Coupon::factory()->create($attributes)->fresh();
}
