<?php

declare(strict_types=1);

use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Enums\ProjectStatusEnum;
use Project\Default\Module\Exceptions\Rule\Project\ProjectDisableChange;
use Project\Menu\Module\Actions\ProjectMenu\CreateProjectMenuAction;
use Project\Menu\Module\Data\ProjectMenu\CreateProjectMenuData;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-project', 'module-project-menu');

beforeEach(function (): void {
    $this->projectEntity = createProject();
});

test('successfully create new project menu', function (): void {
    $data = CreateProjectMenuData::from(makeProjectMenuData());

    $projectMenu = (new CreateProjectMenuAction($this->projectEntity, $data))->handle();

    expect($projectMenu->title)->toBe($data->title)
        ->and($projectMenu->annotation)->toBe($data->annotation);
});

test('should throw an error when creating project menu if project status not available', function (): void {
    $this->projectEntity->forceFill([
        ProjectDictionary::FIELD_STATUS => fake()->randomElement(ProjectStatusEnum::disableChange()),
    ])->save();

    (new CreateProjectMenuAction($this->projectEntity, CreateProjectMenuData::from(makeProjectMenuData())))->handle();
})
    ->throws(ProjectDisableChange::class);
