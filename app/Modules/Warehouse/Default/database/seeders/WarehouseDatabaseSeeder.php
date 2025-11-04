<?php

declare(strict_types=1);

namespace Warehouse\Default\Database\Seeders;

use Illuminate\Database\Seeder;

class WarehouseDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AddDefaultWarehousesSeeder::class,
        ]);
    }
}
