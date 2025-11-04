<?php

declare(strict_types=1);

use Default\User\Module\Actions\ChangeStatusUserAction;
use Default\User\Module\Data\User\ChangeStatusUserData;
use Default\User\Module\Dictionaries\UserDictionary;
use Default\User\Module\Entities\User;
use Default\User\Module\Enums\UserStatusEnum;
use Default\User\Module\Exceptions\Entity\User\UserNotChangeStatus;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-default', 'module-user');

beforeEach(function (): void {
    $this->userEntity = createUser();
});

test('should throw an error when trying to change user status to New', function (): void {
    $status = UserStatusEnum::NEW;

    $this->userEntity->forceFill([UserDictionary::FIELD_STATUS => UserStatusEnum::OFFLINE])->save();

    (new ChangeStatusUserAction($this->userEntity, ChangeStatusUserData::from(['status' => $status])))->handle();
})
    ->throws(UserNotChangeStatus::class);

test('successfully change user status to Online', function (): void {
    $status = UserStatusEnum::ONLINE;

    (new ChangeStatusUserAction($this->userEntity, ChangeStatusUserData::from(['status' => $status])))->handle();

    /** @var User $findUser */
    $findUser = $this->userEntity->fresh();

    expect($findUser->{UserDictionary::FIELD_STATUS})->toBe($status);
});

test('successfully change user status to Offline', function (): void {
    $status = UserStatusEnum::OFFLINE;

    (new ChangeStatusUserAction($this->userEntity, ChangeStatusUserData::from(['status' => $status])))->handle();

    /** @var User $findUser */
    $findUser = $this->userEntity->fresh();

    expect($findUser->{UserDictionary::FIELD_STATUS})->toBe($status);
});
