<?php

declare(strict_types=1);

namespace Shop\Default\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Shop\Default\Module\Entities\Shop;

class ShopFactory extends Factory
{
    protected $model = Shop::class;

    public function definition(): array
    {
        return [];
    }
}
