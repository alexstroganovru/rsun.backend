<?php

declare(strict_types=1);

namespace Project\Product\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Project\Product\Module\Dictionaries\ProjectProductDictionary;
use Project\Product\Module\Entities\ProjectProduct;
use Str;

final class ProjectProductFactory extends Factory
{
    protected $model = ProjectProduct::class;

    public function definition(): array
    {
        return [
            ProjectProductDictionary::FIELD_ARTICLE => Str::random(5),

            ProjectProductDictionary::FIELD_TITLE => $this->faker->unique()->word,
            ProjectProductDictionary::FIELD_VARIANT => $this->faker->word,

            ProjectProductDictionary::FIELD_ANNOTATION => $this->faker->sentence,
            ProjectProductDictionary::FIELD_DESCRIPTION => $this->faker->sentence,

            ProjectProductDictionary::FIELD_PRICE => random_int(0, 5000),
        ];
    }
}
