<?php

declare(strict_types=1);

namespace Shop\Order\database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Shop\Order\Module\Dictionaries\OrderContactDictionary;
use Shop\Order\Module\Entities\OrderContact;

final class OrderContactFactory extends Factory
{
    protected $model = OrderContact::class;

    public function definition(): array
    {
        return [
            OrderContactDictionary::FIELD_PHONE => $this->faker->phoneNumber,
            OrderContactDictionary::FIELD_EMAIL => $this->faker->email,

            OrderContactDictionary::FIELD_FIRSTNAME => $this->faker->firstName,
            OrderContactDictionary::FIELD_LASTNAME => $this->faker->lastName,
        ];
    }
}
