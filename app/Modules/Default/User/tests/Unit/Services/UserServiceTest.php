<?php

declare(strict_types=1);

use Default\User\Module\Data\User\ChangeStatusUserData;
use Default\User\Module\Data\User\UpdateUserData;
use Default\User\Module\Dictionaries\UserDictionary;
use Default\User\Module\Entities\User;
use Default\User\Module\Enums\UserStatusEnum;
use Default\User\Module\Services\UserManager;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-default', 'module-user');

beforeEach(function (): void {
    $this->user = createUser();

    $this->userService = UserManager::service($this->user);
});

test('successfully update user', function (): void {
    $data = UpdateUserData::from(makeUser());

    $this->userService->update($data, refresh: true);

    $findUser = $this->userService->get();

    expect($findUser->{UserDictionary::FIELD_EMAIL})->toBe($data->email)
        ->and($findUser->{UserDictionary::FIELD_PHONE})->toBe($data->phone);
});

test('successfully delete user', function (): void {
    $this->userService->delete();

    $existsUser = User::query()->whereKey($this->user->getKey())->exists();

    expect($existsUser)->toBeFalse();
});

test('successfully change status user ---> Moved to ChangeStatusUserActionTest', function (): void {
    $this->userService
        ->changeStatus(ChangeStatusUserData::from(['status' => UserStatusEnum::ONLINE]));

    expect(true)->toBeTrue();
});

// ---

function makeUser(array $attributes = []): array
{
    return [
        UserDictionary::FIELD_FIRSTNAME => Arr::get($attributes, UserDictionary::FIELD_FIRSTNAME, fake()->firstName),
        UserDictionary::FIELD_MIDDLENAME => Arr::get($attributes, UserDictionary::FIELD_MIDDLENAME),
        UserDictionary::FIELD_LASTNAME => Arr::get($attributes, UserDictionary::FIELD_LASTNAME, fake()->lastName),

        UserDictionary::FIELD_PHONE => Arr::get($attributes, UserDictionary::FIELD_PHONE, generatePhone()),
        UserDictionary::FIELD_EMAIL => Arr::get($attributes, UserDictionary::FIELD_EMAIL, generateEmail()),
    ];
}

function createUser(array $attributes = []): User
{
    return User::factory()->create($attributes)->fresh();
}

// ---

function generatePhone(bool $unique = true): string
{
    if (! $unique) {
        return '7'.random_int(1111111, 9999999);
    }

    do {
        $phone = '7999'.random_int(1111111, 9999999);
    } while (User::query()->where(UserDictionary::FIELD_PHONE, $phone)->exists());

    return $phone;
}

function generateEmail(bool $unique = true): string
{
    if (! $unique) {
        return fake()->unique()->safeEmail();
    }

    do {
        $email = fake()->unique()->safeEmail();
    } while (User::query()->where(UserDictionary::FIELD_EMAIL, $email)->exists());

    return $email;
}
