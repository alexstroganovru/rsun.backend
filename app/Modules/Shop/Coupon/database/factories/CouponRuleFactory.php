<?php

declare(strict_types=1);

namespace Shop\Coupon\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Shop\Coupon\Module\Dictionaries\CouponRuleDictionary;
use Shop\Coupon\Module\Entities\CouponRule;
use Shop\Coupon\Module\Enums\CouponRuleSubTypeEnum;
use Shop\Coupon\Module\Enums\CouponRuleTypeEnum;

final class CouponRuleFactory extends Factory
{
    protected $model = CouponRule::class;

    public function definition(): array
    {
        return [
            CouponRuleDictionary::FIELD_TYPE => fake()->randomElement(CouponRuleTypeEnum::cases()),
            CouponRuleDictionary::FIELD_SUBTYPE => fake()->randomElement(CouponRuleSubTypeEnum::cases()),
            CouponRuleDictionary::FIELD_VALUE => random_int(1, 10),
        ];
    }
}
