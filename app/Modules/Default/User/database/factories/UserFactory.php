<?php

declare(strict_types=1);

namespace Default\User\Database\Factories;

use Default\User\Module\Dictionaries\UserDictionary;
use Default\User\Module\Entities\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            UserDictionary::FIELD_FIRSTNAME => fake()->firstName,
            UserDictionary::FIELD_MIDDLENAME => null,
            UserDictionary::FIELD_LASTNAME => fake()->lastName,

            UserDictionary::FIELD_PHONE => '7999'.random_int(1111111, 9999999),
            UserDictionary::FIELD_EMAIL => fake()->unique()->safeEmail,
        ];
    }
}
