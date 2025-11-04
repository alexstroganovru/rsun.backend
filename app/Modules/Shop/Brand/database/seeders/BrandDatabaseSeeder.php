<?php

declare(strict_types=1);

namespace Shop\Brand\Database\Seeders;

use Illuminate\Database\Seeder;

class BrandDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AddDefaultBrandsSeeder::class);
    }
}
