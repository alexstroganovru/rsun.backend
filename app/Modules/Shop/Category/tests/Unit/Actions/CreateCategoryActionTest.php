<?php

declare(strict_types=1);

use Shop\Category\Module\Actions\CreateCategoryAction;
use Shop\Category\Module\Data\Category\CreateCategoryData;
use Shop\Category\Module\Dictionaries\CategoryDictionary;
use Shop\Category\Module\Exceptions\Entity\CategoryParentNotFound;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-shop', 'module-category');

test('successfully create new category', function (): void {
    $data = CreateCategoryData::from(makeCategoryData());

    $category = (new CreateCategoryAction($data))->handle();

    expect($category->title)->toBe($data->title)
        ->and($category->annotation)->toBe($data->annotation)
        ->and($category->description)->toBe($data->description);
});

test('successfully create new children category', function (): void {
    $data = CreateCategoryData::from(makeProductData([
        CategoryDictionary::FIELD_PARENT_ID => createCategory()->getKey(),
    ]));

    $category = (new CreateCategoryAction($data))->handle();

    expect($category->getParentKey())->toBe($data->parent_id);
});

test('should throw an error when the parent category not found', function (): void {
    $data = CreateCategoryData::from(makeCategoryData([
        CategoryDictionary::FIELD_PARENT_ID => Str::uuid()->toString(),
    ]));

    (new CreateCategoryAction($data))->handle();
})
    ->throws(CategoryParentNotFound::class);
