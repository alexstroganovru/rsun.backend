<?php

declare(strict_types=1);

use Shop\Product\Module\Actions\CreateProductAction;
use Shop\Product\Module\Data\Product\CreateProductData;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Exceptions\Entity\Product\ProductParentNotFound;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-shop', 'module-product');

test('successfully create new product', function (): void {
    $data = CreateProductData::from(makeProductData());

    $product = (new CreateProductAction($data))->handle();

    expect($product->title)->toBe($data->title)
        ->and($product->annotation)->toBe($data->annotation)
        ->and($product->description)->toBe($data->description)
        ->and($product->article)->toBe($data->article)
        ->and($product->variant)->toBe($data->variant)
        ->and($product->price)->toBe($data->price)
        ->and($product->currency)->toBe($data->currency)
        ->and($product->parent_id)->toBe($data->parent_id);
});

test('successfully create new sub product', function (): void {
    $data = CreateProductData::from(makeProductData([
        ProductDictionary::FIELD_PARENT_ID => createProduct()->getKey(),
    ]));

    $product = (new CreateProductAction($data))->handle();

    expect($product->parent_id)->toBe($data->parent_id);
});

test('should throw an error when the parent product not found', function (): void {
    $data = CreateProductData::from(makeProductData([
        ProductDictionary::FIELD_PARENT_ID => Str::uuid()->toString(),
    ]));

    (new CreateProductAction($data))->handle();
})
    ->throws(ProductParentNotFound::class);
