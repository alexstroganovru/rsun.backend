<?php

declare(strict_types=1);

use Default\Page\Module\Actions\PageComponent\ChangeStatusPageComponentAction;
use Default\Page\Module\Data\PageComponent\ChangeStatusPageComponentData;
use Default\Page\Module\Dictionaries\PageComponentDictionary;
use Default\Page\Module\Entities\PageComponent;
use Default\Page\Module\Enums\PageComponentStatusEnum;
use Default\Page\Module\Exceptions\Entity\PageComponent\PageComponentNotChangeStatus;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-default', 'module-page');

beforeEach(function (): void {
    $this->pageEntity = createPage();
    $this->pageComponentEntity = createPageComponent($this->pageEntity);
});

test('should throw an error when trying to change page component status to New', function (): void {
    $status = PageComponentStatusEnum::NEW;

    $this->pageComponentEntity->forceFill([PageComponentDictionary::FIELD_STATUS => PageComponentStatusEnum::OFFLINE])->save();

    (new ChangeStatusPageComponentAction(
        $this->pageEntity,
        $this->pageComponentEntity,
        ChangeStatusPageComponentData::from(['status' => $status]))
    )->handle();
})
    ->throws(PageComponentNotChangeStatus::class);

test('successfully change page component status to Online', function (): void {
    $status = PageComponentStatusEnum::ONLINE;

    (new ChangeStatusPageComponentAction(
        $this->pageEntity,
        $this->pageComponentEntity,
        ChangeStatusPageComponentData::from(['status' => $status]))
    )->handle();

    /** @var PageComponent $findPageComponent */
    $findPageComponent = $this->pageComponentEntity->fresh();

    expect($findPageComponent->{PageComponentDictionary::FIELD_STATUS})->toBe($status);
});

test('successfully change page component status to Offline', function (): void {
    $status = PageComponentStatusEnum::OFFLINE;

    (new ChangeStatusPageComponentAction(
        $this->pageEntity,
        $this->pageComponentEntity,
        ChangeStatusPageComponentData::from(['status' => $status]))
    )->handle();

    /** @var PageComponent $findPageComponent */
    $findPageComponent = $this->pageComponentEntity->fresh();

    expect($findPageComponent->{PageComponentDictionary::FIELD_STATUS})->toBe($status);
});

test('successfully change page component status to Draft', function (): void {
    $status = PageComponentStatusEnum::DRAFT;

    (new ChangeStatusPageComponentAction(
        $this->pageEntity,
        $this->pageComponentEntity,
        ChangeStatusPageComponentData::from(['status' => $status]))
    )->handle();

    /** @var PageComponent $findPageComponent */
    $findPageComponent = $this->pageComponentEntity->fresh();

    expect($findPageComponent->{PageComponentDictionary::FIELD_STATUS})->toBe($status);
});
