<?php

declare(strict_types=1);

namespace Shop\Discount\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Shop\Discount\Module\Dictionaries\DiscountDictionary;
use Shop\Discount\Module\Entities\Discount;
use Shop\Discount\Module\Enums\DiscountTypeEnum;

final class DiscountFactory extends Factory
{
    protected $model = Discount::class;

    public function definition(): array
    {
        $type = $this->faker->randomElement(DiscountTypeEnum::cases());

        return [
            DiscountDictionary::FIELD_TYPE => $type,

            DiscountDictionary::FIELD_TITLE => $this->faker->sentence(4),
            DiscountDictionary::FIELD_ANNOTATION => $this->faker->sentence(3),

            DiscountDictionary::FIELD_VALUE => $this->value($type),

            DiscountDictionary::FIELD_IS_MULTI => (bool) random_int(0, 1),
        ];
    }

    private function value(DiscountTypeEnum $type): int
    {
        if ($type === DiscountTypeEnum::PERCENTAGE) {
            return random_int(0, 50);
        }

        if ($type === DiscountTypeEnum::FIXED_AMOUNT) {
            return random_int(100, 1000);
        }

        return random_int(1, 500);
    }
}
