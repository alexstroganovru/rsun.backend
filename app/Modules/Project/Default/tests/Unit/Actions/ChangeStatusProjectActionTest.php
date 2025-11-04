<?php

declare(strict_types=1);

use Project\Default\Module\Actions\Project\ChangeStatusProjectAction;
use Project\Default\Module\Data\Project\ChangeStatusProjectData;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Entities\Project;
use Project\Default\Module\Enums\ProjectStatusEnum;
use Project\Default\Module\Exceptions\Entity\Project\ProjectNotChangeStatus;
use Project\Default\Module\Exceptions\Rule\Project\ProjectDisableChange;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-project', 'module-project');

beforeEach(function (): void {
    $this->projectEntity = createProject();
});

test('should throw an error when trying to change project status to New', function (): void {
    $status = ProjectStatusEnum::NEW;

    $this->projectEntity->forceFill([ProjectDictionary::FIELD_STATUS => ProjectStatusEnum::ONLINE])->save();

    (new ChangeStatusProjectAction($this->projectEntity, ChangeStatusProjectData::from(['status' => $status])))->handle();
})
    ->throws(ProjectNotChangeStatus::class);

test('successfully change project status to Online', function (): void {
    $status = ProjectStatusEnum::ONLINE;

    (new ChangeStatusProjectAction($this->projectEntity, ChangeStatusProjectData::from(['status' => $status])))->handle();

    /** @var Project $findProject */
    $findProject = $this->projectEntity->fresh();

    expect($findProject->{ProjectDictionary::FIELD_STATUS})->toBe($status);
});

test('successfully change project status to Offline', function (): void {
    $status = ProjectStatusEnum::OFFLINE;

    (new ChangeStatusProjectAction($this->projectEntity, ChangeStatusProjectData::from(['status' => $status])))->handle();

    /** @var Project $findProject */
    $findProject = $this->projectEntity->fresh();

    expect($findProject->{ProjectDictionary::FIELD_STATUS})->toBe($status);
});

test('should throw an error when changing status if status not available', function (): void {
    $this->projectEntity->forceFill([
        ProjectDictionary::FIELD_STATUS => fake()->randomElement(ProjectStatusEnum::disableChange()),
    ])->save();

    (new ChangeStatusProjectAction($this->projectEntity, ChangeStatusProjectData::from([
        'status' => ProjectStatusEnum::NEW,
    ])))->handle();
})
    ->throws(ProjectDisableChange::class);
