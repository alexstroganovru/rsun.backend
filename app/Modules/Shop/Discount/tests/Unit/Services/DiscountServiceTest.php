<?php

declare(strict_types=1);

use Shop\Discount\Module\Data\Discount\ChangeStatusDiscountData;
use Shop\Discount\Module\Data\Discount\UpdateDiscountData;
use Shop\Discount\Module\Dictionaries\DiscountDictionary;
use Shop\Discount\Module\Entities\Discount;
use Shop\Discount\Module\Enums\DiscountStatusEnum;
use Shop\Discount\Module\Enums\DiscountTypeEnum;
use Shop\Discount\Module\Services\DiscountManager;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-shop', 'module-discount');

beforeEach(function (): void {
    $this->discount = createDiscount();

    $this->discountService = DiscountManager::service($this->discount);
});

test('successfully update discount', function (): void {
    $data = UpdateDiscountData::from(makeDiscountData());

    $this->discountService->update($data, refresh: true);

    $findDiscount = $this->discountService->get();

    expect($findDiscount->title)->toBe($data->title)
        ->and($findDiscount->annotation)->toBe($data->annotation)
        ->and($findDiscount->value)->toBe($data->value)
        ->and($findDiscount->limit)->toBe($data->limit)
        ->and($findDiscount->is_multi)->toBe($data->is_multi)
        ->and($findDiscount->start_at?->format('d-m-Y'))->toBe($data->start_at?->format('d-m-Y'))
        ->and($findDiscount->end_at?->format('d-m-Y'))->toBe($data->end_at?->format('d-m-Y'));
});

test('successfully delete discount', function (): void {
    $this->discountService->delete();

    $existsDiscount = Discount::query()->whereKey($this->discount->getKey())->exists();

    expect($existsDiscount)->toBeFalse();
});

test('successfully change status discount ---> Moved to ChangeStatusDiscountActionTest', function (): void {
    $this->discountService
        ->changeStatus(ChangeStatusDiscountData::from(['status' => DiscountStatusEnum::ONLINE]));

    expect(true)->toBeTrue();
});

test('successfully calculate total applied value for discount ---> Moved to CalculateTotalAppliedDiscountActionTest', function (): void {
    $this->discountService->calculateTotalApplied(100);

    expect(true)->toBeTrue();
});

// ---

function makeDiscountData(array $attributes = []): array
{
    $type = Arr::get($attributes, DiscountDictionary::FIELD_TYPE, fake()->randomElement(DiscountTypeEnum::cases()));

    return [
        DiscountDictionary::FIELD_TYPE => $type,

        DiscountDictionary::FIELD_TITLE => Arr::get($attributes, DiscountDictionary::FIELD_TITLE, fake()->sentence(3)),
        DiscountDictionary::FIELD_ANNOTATION => Arr::get($attributes, DiscountDictionary::FIELD_ANNOTATION, fake()->sentence(8)),

        DiscountDictionary::FIELD_VALUE => Arr::get($attributes, DiscountDictionary::FIELD_VALUE, static function () use ($type): int {
            if ($type === DiscountTypeEnum::PERCENTAGE) {
                return random_int(0, 50);
            }

            if ($type === DiscountTypeEnum::FIXED_AMOUNT) {
                return random_int(100, 1000);
            }

            return random_int(1, 500);
        }),

        DiscountDictionary::FIELD_LIMIT => Arr::get($attributes, DiscountDictionary::FIELD_LIMIT, random_int(-1, 1000)),

        DiscountDictionary::FIELD_IS_MULTI => (bool) random_int(0, 1),

        DiscountDictionary::FIELD_START_AT => (bool) random_int(0, 1) ? now()->subDays(random_int(1, 100)) : null,
        DiscountDictionary::FIELD_END_AT => (bool) random_int(0, 1) ? now()->addDays(random_int(1, 100)) : null,
    ];
}

function createDiscount(array $attributes = []): Discount
{
    return Discount::factory()->create($attributes)->fresh();
}
