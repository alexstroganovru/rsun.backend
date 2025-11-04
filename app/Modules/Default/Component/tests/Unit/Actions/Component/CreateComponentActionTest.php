<?php

declare(strict_types=1);

use Default\Component\Module\Actions\CreateComponentAction;
use Default\Component\Module\Data\Component\CreateComponentData;
use Default\Component\Module\Dictionaries\ComponentGroupDictionary;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-default', 'module-component');

test('successfully create new component', function (): void {
    $data = CreateComponentData::from(makeComponentData());

    $component = (new CreateComponentAction($data))->handle();

    expect($component->type)->toBe($data->type)
        ->and($component->title)->toBe($data->title)
        ->and($component->annotation)->toBe($data->annotation);
});

test('successfully create new component and attach to group', function (): void {
    $componentGroup = createComponentGroup();

    $data = CreateComponentData::from(makeComponentData([
        ComponentGroupDictionary::FIELD_RELATION_ID => $componentGroup->getKey(),
    ]));

    $component = (new CreateComponentAction($data))->handle();

    expect($component->type)->toBe($data->type)
        ->and($component->title)->toBe($data->title)
        ->and($component->annotation)->toBe($data->annotation)
        ->and($component->{ComponentGroupDictionary::FIELD_RELATION_ID})->toBe($data->component_group_id);
});
