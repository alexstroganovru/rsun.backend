<?php

declare(strict_types=1);

use Default\Component\Module\Data\Component\ChangeStatusComponentData;
use Default\Component\Module\Data\Component\UpdateComponentData;
use Default\Component\Module\Dictionaries\ComponentDictionary;
use Default\Component\Module\Dictionaries\ComponentGroupDictionary;
use Default\Component\Module\Entities\Component;
use Default\Component\Module\Enums\ComponentStatusEnum;
use Default\Component\Module\Enums\ComponentTypeEnum;
use Default\Component\Module\Services\ComponentManager;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-default', 'module-component');

beforeEach(function (): void {
    $this->component = createComponent();

    $this->componentService = ComponentManager::service($this->component);
});

test('successfully update component', function (): void {
    $data = UpdateComponentData::from(makeComponentData());

    $this->componentService->update($data, refresh: true);

    $findComponent = $this->componentService->get();

    expect($findComponent->title)->toBe($data->title)
        ->and($findComponent->annotation)->toBe($data->annotation);
});

test('successfully change group for component', function (): void {
    $componentGroup = createComponentGroup();

    $data = UpdateComponentData::from(makeComponentData([
        ...$this->componentService->get()->toArray(),
        ComponentGroupDictionary::FIELD_RELATION_ID => $componentGroup->getKey(),
    ]));

    $this->componentService->update($data, refresh: true);

    $findComponent = $this->componentService->get();

    expect($findComponent->{ComponentGroupDictionary::FIELD_RELATION_ID})->toBe($data->component_group_id);
});

test('successfully delete component', function (): void {
    $this->componentService->delete();

    $existsComponent = Component::query()->whereKey($this->component->getKey())->exists();

    expect($existsComponent)->toBeFalse();
});

test('successfully change status component ---> Moved to ChangeStatusComponentActionTest', function (): void {
    $this->componentService
        ->changeStatus(ChangeStatusComponentData::from(['status' => ComponentStatusEnum::ONLINE]));

    expect(true)->toBeTrue();
});

// ---

function makeComponentData(array $attributes = []): array
{
    return [
        ComponentDictionary::FIELD_TYPE => Arr::get($attributes, ComponentDictionary::FIELD_TYPE, fake()->randomElement(ComponentTypeEnum::cases())),

        ComponentDictionary::FIELD_TITLE => Arr::get($attributes, ComponentDictionary::FIELD_TITLE, fake()->unique()->word),
        ComponentDictionary::FIELD_ANNOTATION => Arr::get($attributes, ComponentDictionary::FIELD_ANNOTATION, fake()->unique()->sentence),

        ComponentGroupDictionary::FIELD_RELATION_ID => Arr::get($attributes, ComponentGroupDictionary::FIELD_RELATION_ID),
    ];
}

function createComponent(array $attributes = []): Component
{
    return Component::factory()->create($attributes)->fresh();
}
