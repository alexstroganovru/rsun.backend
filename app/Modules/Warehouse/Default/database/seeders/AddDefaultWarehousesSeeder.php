<?php

declare(strict_types=1);

namespace Warehouse\Default\Database\Seeders;

use Illuminate\Database\Seeder;
use Throwable;
use Warehouse\Default\Module\Entities\Warehouse;

class AddDefaultWarehousesSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        try {
            $warehouses = $this->getData();
        } catch (Throwable $e) {
            report($e);
            $this->command->warn('File warehouses.json - not found');
            return;
        }

        collect($warehouses)->each(function (array $warehouseData): void {
            [$warehouseData] = $this->handleData($warehouseData);

            $this->createWarehouse($warehouseData);
        });
    }

    private function getData(): array
    {
        return json_decode(file_get_contents(__DIR__.'/data/warehouses.json'), true, 512, JSON_THROW_ON_ERROR);
    }

    private function handleData(array $data): array
    {
        return [$data];
    }

    // ---

    private function createWarehouse(array $warehouseData): Warehouse
    {
        return Warehouse::factory()->create($warehouseData);
    }
}
