<?php

declare(strict_types=1);

use Default\Component\Module\Actions\CreateComponentGroupAction;
use Default\Component\Module\Data\ComponentGroup\CreateComponentGroupData;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-default', 'module-component');

test('successfully create new component', function (): void {
    $data = CreateComponentGroupData::from(makeComponentGroupData());

    $componentGroup = (new CreateComponentGroupAction($data))->handle();

    expect($componentGroup->title)->toBe($data->title)
        ->and($componentGroup->annotation)->toBe($data->annotation);
});
