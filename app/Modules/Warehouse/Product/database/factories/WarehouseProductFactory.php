<?php

declare(strict_types=1);

namespace Warehouse\Product\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Str;
use Warehouse\Product\Module\Dictionaries\WarehouseProductDictionary;
use Warehouse\Product\Module\Entities\WarehouseProduct;

final class WarehouseProductFactory extends Factory
{
    protected $model = WarehouseProduct::class;

    public function definition(): array
    {
        return [
            WarehouseProductDictionary::FIELD_IDENTIFIER => Str::random(6),
            WarehouseProductDictionary::FIELD_TITLE => $this->faker->unique()->word,
            WarehouseProductDictionary::FIELD_PRICE => random_int(0, 5000),
            WarehouseProductDictionary::FIELD_QUANTITY => random_int(0, 100),
        ];
    }
}
