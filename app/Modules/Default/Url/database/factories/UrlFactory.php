<?php

declare(strict_types=1);

namespace Default\Url\Database\Factories;

use Default\Url\Module\Dictionaries\UrlDictionary;
use Default\Url\Module\Entities\Url;
use Illuminate\Database\Eloquent\Factories\Factory;

final class UrlFactory extends Factory
{
    protected $model = Url::class;

    public function definition(): array
    {
        return [
            UrlDictionary::FIELD_SLUG => $this->faker->unique()->word,
        ];
    }
}
