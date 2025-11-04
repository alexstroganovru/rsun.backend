<?php

declare(strict_types=1);

use App\Dictionaries\ModelDictionary;
use Default\Page\Module\Dictionaries\PageDictionary;
use Default\Url\Module\Dictionaries\UrlDictionary;
use Default\Url\Module\Entities\Url;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Enums\ProjectStatusEnum;
use Project\Default\Module\Exceptions\Rule\Project\ProjectDisableChange;
use Project\Product\Module\Actions\CreateProjectProductAction;
use Project\Product\Module\Data\ProjectProduct\CreateProjectProductData;
use Project\Product\Module\Dictionaries\ProjectProductDictionary;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-project', 'module-project-product');

beforeEach(function (): void {
    $this->projectEntity = createProject();
});

test('successfully create new project product', function (): void {
    $data = CreateProjectProductData::from(makeProjectProductData());

    $projectProduct = (new CreateProjectProductAction($this->projectEntity, $data))->handle();

    expect($projectProduct->title)->toBe($data->title)
        ->and($projectProduct->annotation)->toBe($data->annotation);
});

test('successfully create new children project product', function (): void {
    $parentProjectProduct = createProjectProductWithUrl($this->projectEntity);
    $data = CreateProjectProductData::from(makeProjectProductData([
        ProjectProductDictionary::FIELD_PARENT_ID => $parentProjectProduct->getKey(),
    ]));

    $projectProduct = (new CreateProjectProductAction($this->projectEntity, $data))->handle();

    expect($projectProduct->getParentKey())->toBe($data->parent_id);
});

test('successfully create new children project product in page', function (): void {
    $page = createProjectPageWithUrl($this->projectEntity);

    $parentProjectProduct = createProjectProductWithUrl($this->projectEntity, [PageDictionary::FIELD_RELATION_ID => $page->getKey()]);

    $parentProjectProductUrl = Url::query()->where(ModelDictionary::FIELD_MORPH_ID, $parentProjectProduct->getKey())->first();
    $pageUrl = Url::query()->where(ModelDictionary::FIELD_MORPH_ID, $page->getKey())->first();

    $parentProjectProductUrl->update([
        UrlDictionary::FIELD_PARENT_ID => $pageUrl->getKey(),
        UrlDictionary::FIELD_PATH => $pageUrl->{UrlDictionary::FIELD_PATH}.$parentProjectProductUrl->{UrlDictionary::FIELD_PATH},
    ]);

    $data = CreateProjectProductData::from(makeProjectProductData([
        ProjectProductDictionary::FIELD_PARENT_ID => $parentProjectProduct->getKey(),
        PageDictionary::FIELD_RELATION_ID => $page->getKey(),
    ]));

    $projectProduct = (new CreateProjectProductAction($this->projectEntity, $data))->handle();

    expect($projectProduct->getParentKey())->toBe($data->parent_id)
        ->and($projectProduct->endpoint)->toBe($pageUrl->getPath().'/'.$projectProduct->url->slug);
});

test('should throw an error when creating new project product if project status not available', function (): void {
    $this->projectEntity->forceFill([
        ProjectDictionary::FIELD_STATUS => fake()->randomElement(ProjectStatusEnum::disableChange()),
    ])->save();

    $data = CreateProjectProductData::from(makeProjectProductData());
    (new CreateProjectProductAction($this->projectEntity, $data))->handle();
})
    ->throws(ProjectDisableChange::class);
