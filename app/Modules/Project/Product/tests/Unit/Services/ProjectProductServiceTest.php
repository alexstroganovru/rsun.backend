<?php

declare(strict_types=1);

use Default\Page\Module\Dictionaries\PageDictionary;
use Default\Url\Module\Dictionaries\UrlDictionary;
use Default\Url\Module\Services\UrlService;
use Illuminate\Support\Str;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Entities\Project;
use Project\Product\Module\Data\ProjectProduct\ChangeStatusProjectProductData;
use Project\Product\Module\Data\ProjectProduct\UpdateProjectProductData;
use Project\Product\Module\Dictionaries\ProjectProductDictionary;
use Project\Product\Module\Entities\ProjectProduct;
use Project\Product\Module\Enums\ProjectProductStatusEnum;
use Project\Product\Module\Services\ProjectProductManager;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-project', 'module-project-product');

beforeEach(function (): void {
    $project = createProject();
    $this->projectProduct = createProjectProduct($project);

    $this->projectProductService = ProjectProductManager::service($project, $this->projectProduct);
});

test('successfully update project product', function (): void {
    $data = UpdateProjectProductData::from(makeProjectProductData());

    $this->projectProductService->update($data, refresh: true);

    $findProjectProduct = $this->projectProductService->get();

    expect($findProjectProduct->title)->toBe($data->title)
        ->and($findProjectProduct->annotation)->toBe($data->annotation);
});

test('successfully delete project product', function (): void {
    $this->projectProductService->delete();

    $existsProjectProduct = ProjectProduct::query()->whereKey($this->projectProduct->getKey())->exists();

    expect($existsProjectProduct)->toBeFalse();
});

test('successfully change status project product ---> Moved to ChangeStatusProjectProductActionTest', function (): void {
    $this->projectProductService
        ->changeStatus(ChangeStatusProjectProductData::from(['status' => ProjectProductStatusEnum::ONLINE]));

    expect(true)->toBeTrue();
});

// ---

function makeProjectProductData(array $attributes = []): array
{
    return [
        ProjectProductDictionary::FIELD_PARENT_ID => Arr::get($attributes, ProjectProductDictionary::FIELD_PARENT_ID),

        PageDictionary::FIELD_RELATION_ID => Arr::get($attributes, PageDictionary::FIELD_RELATION_ID),

        ProjectProductDictionary::FIELD_TITLE => Arr::get($attributes, ProjectProductDictionary::FIELD_TITLE, fake()->unique()->word),
        ProjectProductDictionary::FIELD_ANNOTATION => Arr::get($attributes, ProjectProductDictionary::FIELD_ANNOTATION, fake()->sentence),
        ProjectProductDictionary::FIELD_DESCRIPTION => Arr::get($attributes, ProjectProductDictionary::FIELD_DESCRIPTION, fake()
            ->sentence),

        ProjectProductDictionary::FIELD_ARTICLE => Arr::get($attributes, ProjectProductDictionary::FIELD_ARTICLE,
            Str::random(5)),
    ];
}

function createProjectProduct(Project $project, array $attributes = []): ProjectProduct
{
    $projectProduct = ProjectProduct::factory()->create(makeProjectProductData($attributes))->fresh();

    $projectProduct->forceFill([ProjectDictionary::FIELD_RELATION_ID => $project->getKey()])->save();

    return $projectProduct;
}

function createProjectProductWithUrl(Project $project, array $attributes = []): ProjectProduct
{
    $slug = Arr::get($attributes, UrlDictionary::FIELD_SLUG);
    unset($attributes[UrlDictionary::FIELD_SLUG]);

    $projectProduct = createProjectProduct($project, $attributes);

    ! $slug && $slug = str($projectProduct->title)->slug()->toString();

    $projectProduct->url()->create([
        UrlDictionary::FIELD_SLUG => $slug.UrlService::STOP_EXTENSION,
        UrlDictionary::FIELD_PATH => '/'.$slug.UrlService::STOP_EXTENSION,
    ]);
    $projectProduct->clearUrlCache();

    return $projectProduct->fresh();
}
