<?php

declare(strict_types=1);

namespace Warehouse\Product\Database\Seeders;

use Illuminate\Database\Seeder;

class WarehouseProductDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AddDefaultWarehouseProductsSeeder::class,
        ]);
    }
}
