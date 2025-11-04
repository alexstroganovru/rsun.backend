<?php

declare(strict_types=1);

use App\Dictionaries\ModelDictionary;
use Project\Menu\Module\Data\ProjectMenuElement\ChangeStatusProjectMenuElementData;
use Project\Menu\Module\Data\ProjectMenuElement\UpdateProjectMenuElementData;
use Project\Menu\Module\Dictionaries\ProjectMenuElementDictionary;
use Project\Menu\Module\Entities\ProjectMenu;
use Project\Menu\Module\Entities\ProjectMenuElement;
use Project\Menu\Module\Enums\ProjectMenuElementStatusEnum;
use Project\Menu\Module\Services\ProjectMenuManager;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-project', 'module-project-menu');

beforeEach(function (): void {
    $project = createProject();
    $projectMenu = createProjectMenu($project);

    $this->projectMenuElement = createProjectMenuElement($projectMenu);

    $this->projectMenuElementService = ProjectMenuManager::service($project, $projectMenu)
        ->element($this->projectMenuElement);
});

test('successfully update project menu element', function (): void {
    $data = UpdateProjectMenuElementData::from(makeProjectMenuElementData());

    $this->projectMenuElementService->update($data, refresh: true);

    $findProjectMenuElement = $this->projectMenuElementService->get();

    expect($findProjectMenuElement->title)->toBe($data->title);
});

test('successfully delete project menu element', function (): void {
    $this->projectMenuElementService->delete();

    $existsProjectMenuElement = ProjectMenuElement::query()->whereKey($this->projectMenuElement->getKey())->exists();

    expect($existsProjectMenuElement)->toBeFalse();
});

test('successfully change status project menu element ---> Moved to ChangeStatusProjectMenuActionTest', function (): void {
    $this->projectMenuElementService
        ->changeStatus(ChangeStatusProjectMenuElementData::from(['status' => ProjectMenuElementStatusEnum::ONLINE]));

    expect(true)->toBeTrue();
});

// ---

function makeProjectMenuElementData(array $attributes = []): array
{
    return [
        ProjectMenuElementDictionary::FIELD_TITLE => Arr::get(
            $attributes,
            ProjectMenuElementDictionary::FIELD_TITLE,
            fake()->unique()->word
        ),

        ModelDictionary::FIELD_MORPH_ID => Arr::get($attributes, ModelDictionary::FIELD_MORPH_ID),
        ModelDictionary::FIELD_MORPH_TYPE => Arr::get($attributes, ModelDictionary::FIELD_MORPH_TYPE),

        ModelDictionary::FIELD_PARENT_ID => Arr::get($attributes, ModelDictionary::FIELD_PARENT_ID),
    ];
}

function createProjectMenuElement(ProjectMenu $projectMenu, array $attributes = []): ProjectMenuElement
{
    if (empty($attributes[ModelDictionary::FIELD_MORPH_ID]) && empty($attributes[ModelDictionary::FIELD_MORPH_TYPE])) {
        $page = createPageWithUrl();
        $attributes = array_merge($attributes, [
            ModelDictionary::FIELD_MORPH_ID => $page->getKey(),
            ModelDictionary::FIELD_MORPH_TYPE => $page->getMorphClass(),
        ]);
    }

    return $projectMenu->elementList()->create(makeProjectMenuElementData($attributes));
}
