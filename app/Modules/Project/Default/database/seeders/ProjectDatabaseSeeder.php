<?php

declare(strict_types=1);

namespace Project\Default\Database\Seeders;

use Illuminate\Database\Seeder;

class ProjectDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AddDefaultProjectsSeeder::class,
            AddDefaultProjectPagesSeeder::class,
        ]);
    }
}
