<?php

declare(strict_types=1);

namespace Shop\Order\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Shop\Coupon\Module\Dictionaries\CouponDictionary;
use Shop\Order\Module\Dictionaries\OrderCouponDictionary;
use Shop\Order\Module\Entities\OrderCoupon;

final class OrderCouponFactory extends Factory
{
    protected $model = OrderCoupon::class;

    public function definition(): array
    {
        return [
            CouponDictionary::FIELD_RELATION_ID => null,

            OrderCouponDictionary::FIELD_TITLE => $this->faker->title,
            OrderCouponDictionary::FIELD_APPLIED_VALUE => random_int(100, 500),
        ];
    }
}
