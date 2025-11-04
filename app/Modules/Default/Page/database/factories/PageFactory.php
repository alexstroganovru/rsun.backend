<?php

declare(strict_types=1);

namespace Default\Page\Database\Factories;

use Default\Page\Module\Dictionaries\PageDictionary;
use Default\Page\Module\Entities\Page;
use Illuminate\Database\Eloquent\Factories\Factory;
use Str;

final class PageFactory extends Factory
{
    protected $model = Page::class;

    public function definition(): array
    {
        return [
            PageDictionary::FIELD_TITLE => $this->faker->unique()->sentence.' '.Str::random(random_int(5, 10)),
            PageDictionary::FIELD_ANNOTATION => $this->faker->sentence(3),
        ];
    }
}
