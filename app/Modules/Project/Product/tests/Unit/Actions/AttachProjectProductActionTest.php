<?php

declare(strict_types=1);

use Default\Page\Module\Dictionaries\PageDictionary;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Enums\ProjectStatusEnum;
use Project\Default\Module\Exceptions\Rule\Project\ProjectDisableChange;
use Project\Product\Module\Actions\AttachProjectProductAction;
use Project\Product\Module\Data\ProjectProduct\AttachProjectProductData;
use Project\Product\Module\Dictionaries\ProjectProductDictionary;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-project', 'module-project-product');

beforeEach(function (): void {
    $this->projectEntity = createProject();
});

test('successfully attach new project product', function (): void {
    $page = createProjectPageWithUrl($this->projectEntity);
    $product = createProduct();

    $data = AttachProjectProductData::from([PageDictionary::FIELD_RELATION_ID => $page->getKey()]);

    $projectProduct = (new AttachProjectProductAction($this->projectEntity, $product, $data))->handle();

    expect($projectProduct->getProductId())->toBe($product->getKey());
});

test('successfully attach new children project product', function (): void {
    $page = createProjectPageWithUrl($this->projectEntity);

    $product = createProduct();
    $parentProjectProduct = createProjectProductWithUrl($this->projectEntity, [PageDictionary::FIELD_RELATION_ID => $page->getKey()]);

    $data = AttachProjectProductData::from([
        ProjectProductDictionary::FIELD_PARENT_ID => $parentProjectProduct->getKey(),
        PageDictionary::FIELD_RELATION_ID => $page->getKey(),
    ]);

    $projectProduct = (new AttachProjectProductAction($this->projectEntity, $product, $data))->handle();

    expect($projectProduct->getParentKey())->toBe($data->parent_id);
});

test('should throw an error when creating project product if project status not available', function (): void {
    $this->projectEntity->forceFill([
        ProjectDictionary::FIELD_STATUS => fake()->randomElement(ProjectStatusEnum::disableChange()),
    ])->save();

    $page = createProjectPageWithUrl($this->projectEntity);
    $product = createProduct();

    $data = AttachProjectProductData::from([PageDictionary::FIELD_RELATION_ID => $page->getKey()]);

    (new AttachProjectProductAction($this->projectEntity, $product, $data))->handle();
})
    ->throws(ProjectDisableChange::class);
