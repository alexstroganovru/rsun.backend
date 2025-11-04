<?php

declare(strict_types=1);

use Default\Component\Module\Actions\ChangeStatusComponentGroupAction;
use Default\Component\Module\Data\ComponentGroup\ChangeStatusComponentGroupData;
use Default\Component\Module\Dictionaries\ComponentGroupDictionary;
use Default\Component\Module\Entities\Component;
use Default\Component\Module\Enums\ComponentGroupStatusEnum;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-default', 'module-component');

beforeEach(function (): void {
    $this->componentGroupEntity = createComponentGroup();
});

test('successfully change component group status to Online', function (): void {
    $status = ComponentGroupStatusEnum::ONLINE;

    (new ChangeStatusComponentGroupAction(
        $this->componentGroupEntity,
        ChangeStatusComponentGroupData::from(['status' => $status])
    ))->handle();

    /** @var Component $findComponentGroup */
    $findComponentGroup = $this->componentGroupEntity->fresh();

    expect($findComponentGroup->{ComponentGroupDictionary::FIELD_STATUS})->toBe($status);
});

test('successfully change component group status to Offline', function (): void {
    $status = ComponentGroupStatusEnum::OFFLINE;

    (new ChangeStatusComponentGroupAction(
        $this->componentGroupEntity,
        ChangeStatusComponentGroupData::from(['status' => $status])
    ))->handle();

    /** @var Component $findComponentGroup */
    $findComponentGroup = $this->componentGroupEntity->fresh();

    expect($findComponentGroup->{ComponentGroupDictionary::FIELD_STATUS})->toBe($status);
});

test('successfully change component group status to Draft', function (): void {
    $status = ComponentGroupStatusEnum::DRAFT;

    (new ChangeStatusComponentGroupAction(
        $this->componentGroupEntity,
        ChangeStatusComponentGroupData::from(['status' => $status])
    ))->handle();

    /** @var Component $findComponentGroup */
    $findComponentGroup = $this->componentGroupEntity->fresh();

    expect($findComponentGroup->{ComponentGroupDictionary::FIELD_STATUS})->toBe($status);
});
