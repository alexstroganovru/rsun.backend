<?php

declare(strict_types=1);

namespace Shop\Product\Database\Seeders;

use Illuminate\Database\Seeder;

class ProductDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AddDefaultProductFlagsSeeder::class,

            AddDefaultProductsSeeder::class,
        ]);
    }
}
