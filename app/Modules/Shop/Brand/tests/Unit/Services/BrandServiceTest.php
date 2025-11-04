<?php

declare(strict_types=1);

use Shop\Brand\Module\Data\Brand\ChangeStatusBrandData;
use Shop\Brand\Module\Data\Brand\UpdateBrandData;
use Shop\Brand\Module\Dictionaries\BrandDictionary;
use Shop\Brand\Module\Entities\Brand;
use Shop\Brand\Module\Enums\BrandStatusEnum;
use Shop\Brand\Module\Services\BrandManager;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-default', 'module-brand');

beforeEach(function (): void {
    $this->brand = createBrand();

    $this->brandService = BrandManager::service($this->brand);
});

test('successfully update brand', function (): void {
    $data = UpdateBrandData::from(makeBrandData());

    $this->brandService->update($data, refresh: true);

    $findBrand = $this->brandService->get();

    expect($findBrand->title)->toBe($data->title);
});

test('successfully delete brand', function (): void {
    $this->brandService->delete();

    $existsBrand = Brand::query()->whereKey($this->brand->getKey())->exists();

    expect($existsBrand)->toBeFalse();
});

test('successfully change status brand ---> Moved to ChangeStatusBrandActionTest', function (): void {
    $this->brandService
        ->changeStatus(ChangeStatusBrandData::from(['status' => BrandStatusEnum::ONLINE]));

    expect(true)->toBeTrue();
});

// ---

function makeBrandData(array $attributes = []): array
{
    return [
        BrandDictionary::FIELD_TITLE => Arr::get($attributes, BrandDictionary::FIELD_TITLE, fake()->company),
    ];
}

function createBrand(array $attributes = []): Brand
{
    return Brand::factory()->create($attributes)->fresh();
}
