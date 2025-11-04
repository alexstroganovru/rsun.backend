<?php

declare(strict_types=1);

namespace Shop\Order\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Shop\Order\Module\Dictionaries\OrderProductDictionary;
use Shop\Order\Module\Entities\OrderProduct;
use Shop\Product\Module\Dictionaries\ProductDictionary;

final class OrderProductFactory extends Factory
{
    protected $model = OrderProduct::class;

    public function definition(): array
    {
        return [
            ProductDictionary::FIELD_RELATION_ID => null,

            OrderProductDictionary::FIELD_TITLE => $this->faker->title,
            OrderProductDictionary::FIELD_ANNOTATION => $this->faker->sentence,

            OrderProductDictionary::FIELD_BASE_PRICE => random_int(100, 1000),
            OrderProductDictionary::FIELD_PRICE => random_int(500, 2500),

            OrderProductDictionary::FIELD_QUANTITY => random_int(1, 10),
        ];
    }
}
