<?php

declare(strict_types=1);

namespace Database\Seeders;

use Admin\Default\Database\Seeders\AdminDatabaseSeeder;
use Illuminate\Database\Seeder;
use Media\Default\Database\Seeders\MediaDatabaseSeeder;
use Payment\Default\Database\Seeders\PaymentDatabaseSeeder;
use Project\Default\Database\Seeders\ProjectDatabaseSeeder;
use Shop\Default\Database\Seeders\ShopDatabaseSeeder;
use Warehouse\Default\Database\Seeders\WarehouseDatabaseSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            MediaDatabaseSeeder::class,

            ShopDatabaseSeeder::class,
            PaymentDatabaseSeeder::class,
            WarehouseDatabaseSeeder::class,

            AdminDatabaseSeeder::class,
            ProjectDatabaseSeeder::class,
        ]);
    }
}
