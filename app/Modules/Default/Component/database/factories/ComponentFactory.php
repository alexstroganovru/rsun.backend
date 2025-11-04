<?php

declare(strict_types=1);

namespace Default\Component\Database\Factories;

use Default\Component\Module\Dictionaries\ComponentDictionary;
use Default\Component\Module\Entities\Component;
use Default\Component\Module\Enums\ComponentTypeEnum;
use Illuminate\Database\Eloquent\Factories\Factory;

final class ComponentFactory extends Factory
{
    protected $model = Component::class;

    public function definition(): array
    {
        return [
            ComponentDictionary::FIELD_TYPE => $this->faker->randomElement(ComponentTypeEnum::cases()),

            ComponentDictionary::FIELD_TITLE => $this->faker->unique()->sentence,
            ComponentDictionary::FIELD_ANNOTATION => $this->faker->sentence(3),
        ];
    }
}
