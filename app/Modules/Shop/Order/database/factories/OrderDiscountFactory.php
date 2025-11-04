<?php

declare(strict_types=1);

namespace Shop\Order\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Shop\Discount\Module\Dictionaries\DiscountDictionary;
use Shop\Order\Module\Dictionaries\OrderDiscountDictionary;
use Shop\Order\Module\Entities\OrderDiscount;

final class OrderDiscountFactory extends Factory
{
    protected $model = OrderDiscount::class;

    public function definition(): array
    {
        return [
            DiscountDictionary::FIELD_RELATION_ID => null,

            OrderDiscountDictionary::FIELD_TITLE => $this->faker->title,
            OrderDiscountDictionary::FIELD_APPLIED_VALUE => random_int(100, 500),
        ];
    }
}
