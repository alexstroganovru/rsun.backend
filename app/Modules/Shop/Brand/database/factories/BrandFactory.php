<?php

declare(strict_types=1);

namespace Shop\Brand\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Shop\Brand\Module\Dictionaries\BrandDictionary;
use Shop\Brand\Module\Entities\Brand;

final class BrandFactory extends Factory
{
    protected $model = Brand::class;

    public function definition(): array
    {
        return [
            BrandDictionary::FIELD_TITLE => $this->faker->company,
        ];
    }
}
