<?php

declare(strict_types=1);

use Default\Page\Module\Data\Page\ChangeStatusPageData;
use Default\Page\Module\Data\Page\UpdatePageData;
use Default\Page\Module\Data\PageComponent\CreatePageComponentData;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Enums\PageStatusEnum;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Entities\Project;
use Project\Default\Module\Services\ProjectManager;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-project', 'module-project');

beforeEach(function (): void {
    $this->projectEntity = createProject();
    $this->page = createProjectPageWithUrl($this->projectEntity);

    $this->projectPageService = ProjectManager::service($this->projectEntity)->page($this->page);
});

test('successfully update project page', function (): void {
    $data = UpdatePageData::from(makePageData());

    $this->projectPageService->update($data, refresh: true);

    $findProjectPage = $this->projectPageService->get();

    expect($findProjectPage->title)->toBe($data->title)
        ->and($findProjectPage->annotation)->toBe($data->annotation);
});

test('successfully delete project page', function (): void {
    $this->projectPageService->delete();

    $existsProjectPage = $this->projectEntity->page()->whereKey($this->page->getKey())->exists();

    expect($existsProjectPage)->toBeFalse();
});

test('successfully change status project page ---> Moved to ChangePageActionTest', function (): void {
    $this->projectPageService
        ->changeStatus(ChangeStatusPageData::from(['status' => PageStatusEnum::ONLINE]));

    expect(true)->toBeTrue();
});

// ---

test('successfully add component to project page ---> Moved to CreatePageComponentActionTest', function (): void {
    $this->projectPageService->addComponent(CreatePageComponentData::from(makePageComponentData()));

    expect(true)->toBeTrue();
});

test('successfully get project page component service and test he methods ---> Moved to PageComponentServiceTest', function (): void {
    $this->projectPageService->component(createPageComponent($this->page));

    expect(true)->toBeTrue();
});

// ---

function createProjectPage(Project $project, array $attributes = []): Page
{
    $page = createPage($attributes);

    $page->forceFill([ProjectDictionary::FIELD_RELATION_ID => $project->getKey()])->save();

    return $page;
}

function createProjectPageWithUrl(Project $project, array $attributes = []): Page
{
    $page = createPageWithUrl($attributes);

    $page->forceFill([ProjectDictionary::FIELD_RELATION_ID => $project->getKey()])->save();

    return $page;
}
