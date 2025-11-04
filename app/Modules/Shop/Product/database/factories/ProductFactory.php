<?php

declare(strict_types=1);

namespace Shop\Product\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;
use Str;

final class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            ProductDictionary::FIELD_TITLE => $this->faker->unique()->sentence,
            ProductDictionary::FIELD_ANNOTATION => $this->faker->sentence,
            ProductDictionary::FIELD_DESCRIPTION => $this->faker->paragraph,

            ProductDictionary::FIELD_ARTICLE => Str::random(10),
            ProductDictionary::FIELD_VARIANT => $this->faker->word,

            ProductDictionary::FIELD_SPECIFICATION => $this->faker->sentence,

            ProductDictionary::FIELD_PRICE => random_int(0, 5000),
        ];
    }
}
