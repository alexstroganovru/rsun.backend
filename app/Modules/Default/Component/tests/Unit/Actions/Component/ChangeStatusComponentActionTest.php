<?php

declare(strict_types=1);

use Default\Component\Module\Actions\ChangeStatusComponentAction;
use Default\Component\Module\Data\Component\ChangeStatusComponentData;
use Default\Component\Module\Dictionaries\ComponentDictionary;
use Default\Component\Module\Entities\Component;
use Default\Component\Module\Enums\ComponentStatusEnum;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-default', 'module-component');

beforeEach(function (): void {
    $this->componentEntity = createComponent();
});

test('successfully change component status to Online', function (): void {
    $status = ComponentStatusEnum::ONLINE;

    (new ChangeStatusComponentAction($this->componentEntity, ChangeStatusComponentData::from(['status' => $status])))->handle();

    /** @var Component $findComponent */
    $findComponent = $this->componentEntity->fresh();

    expect($findComponent->{ComponentDictionary::FIELD_STATUS})->toBe($status);
});

test('successfully change component status to Offline', function (): void {
    $status = ComponentStatusEnum::OFFLINE;

    (new ChangeStatusComponentAction($this->componentEntity, ChangeStatusComponentData::from(['status' => $status])))->handle();

    /** @var Component $findComponent */
    $findComponent = $this->componentEntity->fresh();

    expect($findComponent->{ComponentDictionary::FIELD_STATUS})->toBe($status);
});

test('successfully change component status to Draft', function (): void {
    $status = ComponentStatusEnum::DRAFT;

    (new ChangeStatusComponentAction($this->componentEntity, ChangeStatusComponentData::from(['status' => $status])))->handle();

    /** @var Component $findComponent */
    $findComponent = $this->componentEntity->fresh();

    expect($findComponent->{ComponentDictionary::FIELD_STATUS})->toBe($status);
});
