<?php

declare(strict_types=1);

use Default\User\Module\Actions\CreateUserAction;
use Default\User\Module\Data\User\CreateUserData;
use Default\User\Module\Dictionaries\UserDictionary;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-default', 'module-user');

test('successfully create new user', function (): void {
    $data = CreateUserData::from(makeUser());

    $user = (new CreateUserAction($data))->handle();

    expect($user->{UserDictionary::FIELD_EMAIL})->toBe($data->email)
        ->and($user->{UserDictionary::FIELD_PHONE})->toBe($data->phone);
});
