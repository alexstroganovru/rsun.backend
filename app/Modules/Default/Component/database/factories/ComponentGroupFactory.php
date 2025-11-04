<?php

declare(strict_types=1);

namespace Default\Component\Database\Factories;

use Default\Component\Module\Dictionaries\ComponentGroupDictionary;
use Default\Component\Module\Entities\ComponentGroup;
use Illuminate\Database\Eloquent\Factories\Factory;

final class ComponentGroupFactory extends Factory
{
    protected $model = ComponentGroup::class;

    public function definition(): array
    {
        return [
            ComponentGroupDictionary::FIELD_TITLE => $this->faker->unique()->sentence,
            ComponentGroupDictionary::FIELD_ANNOTATION => $this->faker->sentence(10),
        ];
    }
}
