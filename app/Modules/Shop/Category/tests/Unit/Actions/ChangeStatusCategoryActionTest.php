<?php

declare(strict_types=1);

use Shop\Category\Module\Actions\ChangeStatusCategoryAction;
use Shop\Category\Module\Data\Category\ChangeStatusCategoryData;
use Shop\Category\Module\Dictionaries\CategoryDictionary;
use Shop\Category\Module\Entities\Category;
use Shop\Category\Module\Enums\CategoryStatusEnum;
use Shop\Category\Module\Exceptions\Entity\Category\CategoryNotChangeStatus;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-shop', 'module-category');

beforeEach(function (): void {
    $this->categoryEntity = createCategory();
});

test('should throw an error when trying to change category status to New', function (): void {
    $status = CategoryStatusEnum::NEW;

    $this->categoryEntity->forceFill([CategoryDictionary::FIELD_STATUS => CategoryStatusEnum::OFFLINE])->save();

    (new ChangeStatusCategoryAction($this->categoryEntity, ChangeStatusCategoryData::from(['status' => $status])))->handle();
})
    ->throws(CategoryNotChangeStatus::class);

test('successfully change category status to Online', function (): void {
    $status = CategoryStatusEnum::ONLINE;

    (new ChangeStatusCategoryAction($this->categoryEntity, ChangeStatusCategoryData::from(['status' => $status])))->handle();

    /** @var Category $findCategory */
    $findCategory = $this->categoryEntity->fresh();

    expect($findCategory->{CategoryDictionary::FIELD_STATUS})->toBe($status);
});

test('successfully change category status to Offline', function (): void {
    $status = CategoryStatusEnum::OFFLINE;

    (new ChangeStatusCategoryAction($this->categoryEntity, ChangeStatusCategoryData::from(['status' => $status])))->handle();

    /** @var Category $findCategory */
    $findCategory = $this->categoryEntity->fresh();

    expect($findCategory->{CategoryDictionary::FIELD_STATUS})->toBe($status);
});
