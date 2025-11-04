<?php

declare(strict_types=1);

namespace Default\Page\Database\Factories;

use Default\Component\Module\Enums\ComponentTypeEnum;
use Default\Page\Module\Dictionaries\PageComponentDictionary;
use Default\Page\Module\Entities\PageComponent;
use Illuminate\Database\Eloquent\Factories\Factory;

final class PageComponentFactory extends Factory
{
    protected $model = PageComponent::class;

    public function definition(): array
    {
        return [
            PageComponentDictionary::FIELD_TYPE => $this->faker->randomElement(ComponentTypeEnum::cases()),

            PageComponentDictionary::FIELD_TITLE => $this->faker->unique()->word,
            PageComponentDictionary::FIELD_ANNOTATION => $this->faker->sentence(3),
        ];
    }
}
