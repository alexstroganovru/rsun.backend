<?php

declare(strict_types=1);

use Shop\Category\Module\Data\Category\ChangeStatusCategoryData;
use Shop\Category\Module\Data\Category\UpdateCategoryData;
use Shop\Category\Module\Dictionaries\CategoryDictionary;
use Shop\Category\Module\Entities\Category;
use Shop\Category\Module\Enums\CategoryStatusEnum;
use Shop\Category\Module\Services\CategoryManager;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-shop', 'module-category');

beforeEach(function (): void {
    $this->category = createCategory();

    $this->categoryService = CategoryManager::service($this->category);
});

test('successfully update category', function (): void {
    $data = UpdateCategoryData::from(makeCategoryData());

    $this->categoryService->update($data, refresh: true);

    $findCategory = $this->categoryService->get();

    expect($findCategory->title)->toBe($data->title)
        ->and($findCategory->annotation)->toBe($data->annotation)
        ->and($findCategory->description)->toBe($data->description);
});

test('successfully delete category', function (): void {
    $this->categoryService->delete();

    $existsCategory = Category::query()->whereKey($this->category->getKey())->exists();

    expect($existsCategory)->toBeFalse();
});

test('successfully change status category ---> Moved to ChangeStatusCategoryActionTest', function (): void {
    $this->categoryService
        ->changeStatus(ChangeStatusCategoryData::from(['status' => CategoryStatusEnum::ONLINE]));

    expect(true)->toBeTrue();
});

// ---

function makeCategoryData(array $attributes = []): array
{
    return [
        CategoryDictionary::FIELD_TITLE => Arr::get($attributes, CategoryDictionary::FIELD_TITLE, fake()->sentence),
        CategoryDictionary::FIELD_ANNOTATION => Arr::get($attributes, CategoryDictionary::FIELD_ANNOTATION, fake()->sentence),
        CategoryDictionary::FIELD_DESCRIPTION => Arr::get($attributes, CategoryDictionary::FIELD_DESCRIPTION, fake()->text),

        CategoryDictionary::FIELD_PARENT_ID => Arr::get($attributes, CategoryDictionary::FIELD_PARENT_ID),
    ];
}

function createCategory(array $attributes = []): Category
{
    return Category::factory()->create($attributes)->fresh();
}
