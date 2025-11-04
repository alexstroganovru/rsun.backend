<?php

declare(strict_types=1);

namespace Shop\Category\Database\Seeders;

use Illuminate\Database\Seeder;

class CategoryDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AddDefaultCategoriesSeeder::class);
    }
}
