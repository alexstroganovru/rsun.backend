<?php

declare(strict_types=1);

namespace Project\Default\Database\Factories;

use Default\Url\Module\Dictionaries\UrlDictionary;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Entities\Project;

class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        return [
            ProjectDictionary::FIELD_TITLE => $this->faker->word,

            ProjectDictionary::FIELD_DOMAIN => Str::random(random_int(5, 10)).'_'.now()->timestamp.'.'.fake()->unique()->domainName,
            ProjectDictionary::FIELD_SSL => $this->faker->boolean,

            UrlDictionary::FIELD_SLUG => $this->faker->slug.'_'.now()->timestamp,
        ];
    }
}
