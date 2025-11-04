<?php

declare(strict_types=1);

use Project\Menu\Module\Actions\ProjectMenu\ChangeStatusProjectMenuAction;
use Project\Menu\Module\Data\ProjectMenu\ChangeStatusProjectMenuData;
use Project\Menu\Module\Dictionaries\ProjectMenuDictionary;
use Project\Menu\Module\Entities\ProjectMenu;
use Project\Menu\Module\Enums\ProjectMenuStatusEnum;
use Project\Menu\Module\Exceptions\Entity\ProjectMenu\ProjectMenuNotChangeStatus;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-project', 'module-project-menu');

beforeEach(function (): void {
    $this->projectEntity = createProject();
    $this->projectMenuEntity = createProjectMenu($this->projectEntity);
});

test('should throw an error when trying to change project menu status to New', function (): void {
    $status = ProjectMenuStatusEnum::NEW;

    $this->projectMenuEntity->forceFill([ProjectMenuDictionary::FIELD_STATUS => ProjectMenuStatusEnum::OFFLINE])->save();

    (new ChangeStatusProjectMenuAction(
        $this->projectEntity,
        $this->projectMenuEntity,
        ChangeStatusProjectMenuData::from(['status' => $status])
    ))->handle();
})
    ->throws(ProjectMenuNotChangeStatus::class);

test('successfully change project menu status to Online', function (): void {
    $status = ProjectMenuStatusEnum::ONLINE;

    (new ChangeStatusProjectMenuAction(
        $this->projectEntity,
        $this->projectMenuEntity,
        ChangeStatusProjectMenuData::from(['status' => $status])
    ))->handle();

    /** @var ProjectMenu $findProjectMenu */
    $findProjectMenu = $this->projectMenuEntity->fresh();

    expect($findProjectMenu->{ProjectMenuDictionary::FIELD_STATUS})->toBe($status);
});

test('successfully change project menu status to Offline', function (): void {
    $status = ProjectMenuStatusEnum::OFFLINE;

    (new ChangeStatusProjectMenuAction(
        $this->projectEntity,
        $this->projectMenuEntity,
        ChangeStatusProjectMenuData::from(['status' => $status])
    ))->handle();

    /** @var ProjectMenu $findProjectMenu */
    $findProjectMenu = $this->projectMenuEntity->fresh();

    expect($findProjectMenu->{ProjectMenuDictionary::FIELD_STATUS})->toBe($status);
});
