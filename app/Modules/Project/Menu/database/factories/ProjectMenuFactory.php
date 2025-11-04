<?php

declare(strict_types=1);

namespace Project\Menu\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Project\Menu\Module\Dictionaries\ProjectMenuDictionary;
use Project\Menu\Module\Entities\ProjectMenu;

class ProjectMenuFactory extends Factory
{
    protected $model = ProjectMenu::class;

    public function definition(): array
    {
        return [
            ProjectMenuDictionary::FIELD_TITLE => $this->faker->sentence,
            ProjectMenuDictionary::FIELD_ANNOTATION => $this->faker->sentence,
        ];
    }
}
