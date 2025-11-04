<?php

declare(strict_types=1);

use Project\Menu\Module\Actions\ProjectMenuElement\ChangeStatusProjectMenuElementAction;
use Project\Menu\Module\Data\ProjectMenuElement\ChangeStatusProjectMenuElementData;
use Project\Menu\Module\Dictionaries\ProjectMenuElementDictionary;
use Project\Menu\Module\Entities\ProjectMenuElement;
use Project\Menu\Module\Enums\ProjectMenuElementStatusEnum;
use Project\Menu\Module\Exceptions\Entity\ProjectMenuElement\ProjectMenuElementNotChangeStatus;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-project', 'module-project-menu');

beforeEach(function (): void {
    $this->projectEntity = createProject();
    $this->projectMenuEntity = createProjectMenu($this->projectEntity);
    $this->projectMenuElementEntity = createProjectMenuElement($this->projectMenuEntity);
});

test('should throw an error when trying to change project menu element status to New', function (): void {
    $status = ProjectMenuElementStatusEnum::NEW;

    $this->projectMenuElementEntity->forceFill([ProjectMenuElementDictionary::FIELD_STATUS => ProjectMenuElementStatusEnum::OFFLINE])->save();

    (new ChangeStatusProjectMenuElementAction(
        $this->projectEntity,
        $this->projectMenuEntity,
        $this->projectMenuElementEntity,
        ChangeStatusProjectMenuElementData::from(['status' => $status])
    ))->handle();
})
    ->throws(ProjectMenuElementNotChangeStatus::class);

test('successfully change project menu element status to Online', function (): void {
    $status = ProjectMenuElementStatusEnum::ONLINE;

    (new ChangeStatusProjectMenuElementAction(
        $this->projectEntity,
        $this->projectMenuEntity,
        $this->projectMenuElementEntity,
        ChangeStatusProjectMenuElementData::from(['status' => $status])
    ))->handle();

    /** @var ProjectMenuElement $findProjectMenuElement */
    $findProjectMenuElement = $this->projectMenuElementEntity->fresh();

    expect($findProjectMenuElement->{ProjectMenuElementDictionary::FIELD_STATUS})->toBe($status);
});

test('successfully change project menu element status to Offline', function (): void {
    $status = ProjectMenuElementStatusEnum::OFFLINE;

    (new ChangeStatusProjectMenuElementAction(
        $this->projectEntity,
        $this->projectMenuEntity,
        $this->projectMenuElementEntity,
        ChangeStatusProjectMenuElementData::from(['status' => $status])
    ))->handle();

    /** @var ProjectMenuElement $findProjectMenuElement */
    $findProjectMenuElement = $this->projectMenuElementEntity->fresh();

    expect($findProjectMenuElement->{ProjectMenuElementDictionary::FIELD_STATUS})->toBe($status);
});
