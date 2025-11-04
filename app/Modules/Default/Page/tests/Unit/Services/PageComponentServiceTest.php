<?php

declare(strict_types=1);

use Default\Component\Module\Enums\ComponentTypeEnum;
use Default\Page\Module\Data\PageComponent\ChangeStatusPageComponentData;
use Default\Page\Module\Data\PageComponent\UpdatePageComponentData;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Entities\PageComponent;
use Default\Page\Module\Enums\PageComponentStatusEnum;
use Default\Page\Module\Services\PageManager;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-default', 'module-page');

beforeEach(function (): void {
    $this->page = createPage();
    $this->pageComponent = createPageComponent($this->page);

    $this->pageComponentService = PageManager::service($this->page)->component($this->pageComponent);
});

test('successfully updated page component', function (): void {
    $data = UpdatePageComponentData::from(makePageComponentData());

    $this->pageComponentService->update($data, refresh: true);

    $findPageComponent = $this->pageComponentService->get();

    expect($findPageComponent->title)->toBe($data->title)
        ->and($findPageComponent->annotation)->toBe($data->annotation)
        ->and($findPageComponent->static)->toBe($data->static);
});

test('successfully deleted page component', function (): void {
    $this->pageComponentService->delete();

    $existsPageComponent = PageComponent::query()->whereKey($this->pageComponent->getKey())->exists();

    expect($existsPageComponent)->toBeFalse();
});

test('successfully change status page component ---> Moved to ChangeStatusPageComponentActionTest', function (): void {
    $this->pageComponentService
        ->changeStatus(ChangeStatusPageComponentData::from(['status' => PageComponentStatusEnum::ONLINE]));

    expect(true)->toBeTrue();
});

function makePageComponentData(array $attributes = []): array
{
    return [
        'type' => fake()->randomElement(ComponentTypeEnum::cases()),

        'title' => Arr::get($attributes, 'title', fake()->sentence),
        'annotation' => Arr::get($attributes, 'annotation', fake()->sentence),

        'static' => Arr::get($attributes, 'static', false),
        'protected' => Arr::get($attributes, 'protected', false),
    ];
}

function createPageComponent(Page $page, array $attributes = []): PageComponent
{
    return $page->componentList()->create(makePageComponentData($attributes));
}
