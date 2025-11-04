<?php

declare(strict_types=1);

use App\Dictionaries\ModelDictionary;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Entities\Project;
use Project\Menu\Module\Data\ProjectMenu\ChangeStatusProjectMenuData;
use Project\Menu\Module\Data\ProjectMenu\UpdateProjectMenuData;
use Project\Menu\Module\Data\ProjectMenuElement\CreateProjectMenuElementData;
use Project\Menu\Module\Dictionaries\ProjectMenuDictionary;
use Project\Menu\Module\Dictionaries\ProjectMenuElementDictionary;
use Project\Menu\Module\Entities\ProjectMenu;
use Project\Menu\Module\Enums\ProjectMenuStatusEnum;
use Project\Menu\Module\Services\ProjectMenuManager;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-project', 'module-project-menu');

beforeEach(function (): void {
    $project = createProject();
    $this->projectMenu = createProjectMenu($project);

    $this->projectMenuService = ProjectMenuManager::service($project, $this->projectMenu);
});

test('successfully update project menu', function (): void {
    $data = UpdateProjectMenuData::from(makeProjectMenuData());

    $this->projectMenuService->update($data, refresh: true);

    $findProjectMenu = $this->projectMenuService->get();

    expect($findProjectMenu->title)->toBe($data->title)
        ->and($findProjectMenu->annotation)->toBe($data->annotation);
});

test('successfully delete project menu', function (): void {
    $this->projectMenuService->delete();

    $existsProjectMenu = ProjectMenu::query()->whereKey($this->projectMenu->getKey())->exists();

    expect($existsProjectMenu)->toBeFalse();
});

test('successfully change status project menu ---> Moved to ChangeStatusProjectMenuActionTest', function (): void {
    $this->projectMenuService
        ->changeStatus(ChangeStatusProjectMenuData::from(['status' => ProjectMenuStatusEnum::ONLINE]));

    expect(true)->toBeTrue();
});

// ---

test('successfully add element to project menu', function (): void {
    $page = createPageWithUrl();

    $data = CreateProjectMenuElementData::from(makeProjectMenuElementData([
        ModelDictionary::FIELD_MORPH_ID => $page->getKey(),
        ModelDictionary::FIELD_MORPH_TYPE => $page->getMorphClass(),
    ]));

    $projectMenuElement = $this->projectMenuService->addElement($data);

    expect($projectMenuElement->title)->toBe($data->title);
});
test('successfully add children element to project menu', function (): void {
    $parentProjectMenuElement = createProjectMenuElement($this->projectMenu);

    $page = createPageWithUrl();
    $data = CreateProjectMenuElementData::from(makeProjectMenuElementData([
        ProjectMenuElementDictionary::FIELD_PARENT_ID => $parentProjectMenuElement->getKey(),

        ModelDictionary::FIELD_MORPH_ID => $page->getKey(),
        ModelDictionary::FIELD_MORPH_TYPE => $page->getMorphClass(),
    ]));

    $projectMenuElement = $this->projectMenuService->addElement($data);

    expect($projectMenuElement->getParentKey())->toBe($data->parent_id);
});

test('successfully get menu element service and test he methods ---> Moved to ProjectMenuElementServiceTest', function (): void {
    $this->projectMenuService->element(createProjectMenuElement($this->projectMenu));

    expect(true)->toBeTrue();
});

// ---

function makeProjectMenuData(array $attributes = []): array
{
    return [
        ProjectMenuDictionary::FIELD_TITLE => Arr::get(
            $attributes,
            ProjectMenuDictionary::FIELD_TITLE,
            fake()->unique()->word
        ),
        ProjectMenuDictionary::FIELD_ANNOTATION => Arr::get(
            $attributes,
            ProjectMenuDictionary::FIELD_ANNOTATION,
            fake()->sentence
        ),
    ];
}

function createProjectMenu(Project $project, array $attributes = []): ProjectMenu
{
    $projectMenu = ProjectMenu::factory()->create($attributes)->fresh();

    $projectMenu->forceFill([ProjectDictionary::FIELD_RELATION_ID => $project->getKey()])->save();

    return $projectMenu;
}
