<?php

declare(strict_types=1);

namespace Shop\Basket\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Shop\Basket\Module\Dictionaries\BasketCouponDictionary;
use Shop\Basket\Module\Entities\BasketCoupon;
use Shop\Coupon\Module\Dictionaries\CouponDictionary;

final class BasketCouponFactory extends Factory
{
    protected $model = BasketCoupon::class;

    public function definition(): array
    {
        return [
            CouponDictionary::FIELD_RELATION_ID => null,

            BasketCouponDictionary::FIELD_TITLE => $this->faker->title,
            BasketCouponDictionary::FIELD_APPLIED_VALUE => random_int(100, 500),
        ];
    }
}
