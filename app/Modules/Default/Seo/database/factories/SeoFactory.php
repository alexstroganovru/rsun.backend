<?php

declare(strict_types=1);

namespace Default\Seo\Database\Factories;

use Default\Seo\Module\Dictionaries\SeoDictionary;
use Default\Seo\Module\Entities\Seo;
use Illuminate\Database\Eloquent\Factories\Factory;

final class SeoFactory extends Factory
{
    protected $model = Seo::class;

    public function definition(): array
    {
        return [
            SeoDictionary::FIELD_TITLE => $this->faker->word,
            SeoDictionary::FIELD_DESCRIPTION => $this->faker->sentence,
            SeoDictionary::FIELD_KEYWORDS => $this->faker->words(5, true),
        ];
    }
}
