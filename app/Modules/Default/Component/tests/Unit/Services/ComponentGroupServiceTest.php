<?php

declare(strict_types=1);

use Default\Component\Module\Data\ComponentGroup\ChangeStatusComponentGroupData;
use Default\Component\Module\Data\ComponentGroup\UpdateComponentGroupData;
use Default\Component\Module\Dictionaries\ComponentGroupDictionary;
use Default\Component\Module\Entities\ComponentGroup;
use Default\Component\Module\Enums\ComponentGroupStatusEnum;
use Default\Component\Module\Services\ComponentGroupManager;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-default', 'module-component');

beforeEach(function (): void {
    $this->componentGroup = createComponentGroup();

    $this->componentGroupService = ComponentGroupManager::service($this->componentGroup);
});

test('successfully update component group', function (): void {
    $data = UpdateComponentGroupData::from(makeComponentGroupData());

    $this->componentGroupService->update($data, refresh: true);

    $findComponentGroup = $this->componentGroupService->get();

    expect($findComponentGroup->title)->toBe($data->title)
        ->and($findComponentGroup->annotation)->toBe($data->annotation);
});

test('successfully delete component group', function (): void {
    $this->componentGroupService->delete();

    $existsComponentGroup = ComponentGroup::query()->whereKey($this->componentGroup->getKey())->exists();

    expect($existsComponentGroup)->toBeFalse();
});

test('successfully change status component group ---> Moved to ChangeStatusComponentGroupActionTest', function (): void {
    $this->componentGroupService
        ->changeStatus(ChangeStatusComponentGroupData::from(['status' => ComponentGroupStatusEnum::ONLINE]));

    expect(true)->toBeTrue();
});

// ---

function makeComponentGroupData(array $attributes = []): array
{
    return [
        ComponentGroupDictionary::FIELD_TITLE => Arr::get($attributes, ComponentGroupDictionary::FIELD_TITLE, fake()->unique()->sentence),
        ComponentGroupDictionary::FIELD_ANNOTATION => Arr::get($attributes, ComponentGroupDictionary::FIELD_ANNOTATION, fake()->unique()
            ->sentence),
    ];
}

function createComponentGroup(array $attributes = []): ComponentGroup
{
    return ComponentGroup::factory()->create($attributes)->fresh();
}
