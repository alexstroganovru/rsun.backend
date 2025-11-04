<?php

declare(strict_types=1);

namespace Shop\Category\Database\Factories;

use Default\Url\Module\Dictionaries\UrlDictionary;
use Illuminate\Database\Eloquent\Factories\Factory;
use Shop\Category\Module\Dictionaries\CategoryDictionary;
use Shop\Category\Module\Entities\Category;

final class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        return [
            CategoryDictionary::FIELD_TITLE => $this->faker->unique()->sentence,
            CategoryDictionary::FIELD_ANNOTATION => $this->faker->sentence,
            CategoryDictionary::FIELD_DESCRIPTION => $this->faker->paragraph,

            UrlDictionary::FIELD_SLUG => now()->timestamp.'_'.$this->faker->unique()->slug,
        ];
    }
}
