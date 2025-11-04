<?php

declare(strict_types=1);

namespace Shop\Discount\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Shop\Discount\Module\Dictionaries\DiscountRuleDictionary;
use Shop\Discount\Module\Entities\DiscountRule;
use Shop\Discount\Module\Enums\DiscountRuleSubTypeEnum;
use Shop\Discount\Module\Enums\DiscountRuleTypeEnum;

final class DiscountRuleFactory extends Factory
{
    protected $model = DiscountRule::class;

    public function definition(): array
    {
        return [
            DiscountRuleDictionary::FIELD_TYPE => $this->faker->randomElement(DiscountRuleTypeEnum::cases()),
            DiscountRuleDictionary::FIELD_SUBTYPE => $this->faker->randomElement(DiscountRuleSubTypeEnum::cases()),
            DiscountRuleDictionary::FIELD_VALUE => random_int(1, 10),
        ];
    }
}
