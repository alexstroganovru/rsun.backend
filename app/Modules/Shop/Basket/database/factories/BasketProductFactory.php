<?php

declare(strict_types=1);

namespace Shop\Basket\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Shop\Basket\Module\Dictionaries\BasketProductDictionary;
use Shop\Basket\Module\Entities\BasketProduct;
use Shop\Product\Module\Dictionaries\ProductDictionary;

final class BasketProductFactory extends Factory
{
    protected $model = BasketProduct::class;

    public function definition(): array
    {
        return [
            ProductDictionary::FIELD_RELATION_ID => null,

            BasketProductDictionary::FIELD_TITLE => $this->faker->title,
            BasketProductDictionary::FIELD_ANNOTATION => $this->faker->sentence,

            BasketProductDictionary::FIELD_PRICE => random_int(500, 2500),
            BasketProductDictionary::FIELD_QUANTITY => random_int(1, 10),
        ];
    }
}
