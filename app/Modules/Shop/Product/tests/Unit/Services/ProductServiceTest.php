<?php

declare(strict_types=1);

use Shop\Product\Module\Data\Product\ChangeStatusProductData;
use Shop\Product\Module\Data\Product\UpdateProductData;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Enums\ProductStatusEnum;
use Shop\Product\Module\Services\ProductManager;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-shop', 'module-product');

beforeEach(function (): void {
    $this->product = createProduct();

    $this->productService = ProductManager::service($this->product);
});

test('successfully update product', function (): void {
    $data = UpdateProductData::from(makeProductData());

    $this->productService->update($data, refresh: true);

    $findProduct = $this->productService->get();

    expect($findProduct->title)->toBe($data->title)
        ->and($findProduct->annotation)->toBe($data->annotation)
        ->and($findProduct->description)->toBe($data->description)
        ->and($findProduct->article)->toBe($data->article)
        ->and($findProduct->variant)->toBe($data->variant)
        ->and($findProduct->price)->toBe($data->price)
        ->and($findProduct->currency)->toBe($data->currency);
});

test('successfully delete product', function (): void {
    $this->productService->delete();

    $existsProduct = Product::query()->whereKey($this->product->getKey())->exists();

    expect($existsProduct)->toBeFalse();
});

test('successfully change status product ---> Moved to ChangeStatusProductActionTest', function (): void {
    $this->productService
        ->changeStatus(ChangeStatusProductData::from(['status' => ProductStatusEnum::ONLINE]));

    expect(true)->toBeTrue();
});

test('successfully media image ---> Moved to ProductImageServiceTest', function (): void {
    $this->productService->media()->image();

    expect(true)->toBeTrue();
});

// ---

function makeProductData(array $attributes = []): array
{
    return [
        ProductDictionary::FIELD_TITLE => Arr::get($attributes, ProductDictionary::FIELD_TITLE, fake()->sentence(3)),
        ProductDictionary::FIELD_ANNOTATION => Arr::get($attributes, ProductDictionary::FIELD_ANNOTATION, fake()->sentence(8)),
        ProductDictionary::FIELD_DESCRIPTION => Arr::get($attributes, ProductDictionary::FIELD_DESCRIPTION, fake()->text),

        ProductDictionary::FIELD_ARTICLE => Arr::get($attributes, ProductDictionary::FIELD_ARTICLE, fake()->word),
        ProductDictionary::FIELD_VARIANT => Arr::get($attributes, ProductDictionary::FIELD_VARIANT, Str::random(5)),

        ProductDictionary::FIELD_PRICE => Arr::get($attributes, ProductDictionary::FIELD_PRICE, fake()->numberBetween(1,
            10000)),

        ProductDictionary::FIELD_MINIMAL => Arr::get($attributes, ProductDictionary::FIELD_MINIMAL, 1),

        ProductDictionary::FIELD_UNIT => Arr::get($attributes, ProductDictionary::FIELD_UNIT),

        ProductDictionary::FIELD_PARENT_ID => Arr::get($attributes, ProductDictionary::FIELD_PARENT_ID),

    ];
}

function createProduct(array $attributes = []): Product
{
    return Product::factory()->create($attributes)->fresh();
}
