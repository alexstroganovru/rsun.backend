<?php

declare(strict_types=1);

namespace Warehouse\Default\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Warehouse\Default\Module\Dictionaries\WarehouseDictionary;
use Warehouse\Default\Module\Entities\Warehouse;

class WarehouseFactory extends Factory
{
    protected $model = Warehouse::class;

    public function definition(): array
    {
        return [
            WarehouseDictionary::FIELD_TITLE => $this->faker->sentence,
        ];
    }
}
