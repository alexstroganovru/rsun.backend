<?php

declare(strict_types=1);

namespace Shop\Product\database\seeders;

use Illuminate\Database\Seeder;
use Shop\Product\Module\Entities\Flag\ProductFlag;
use Throwable;

class AddDefaultProductFlagsSeeder extends Seeder
{
    public function run(): void
    {
        try {
            $flags = $this->getData();
        } catch (Throwable $e) {
            report($e);
            $this->command->warn('File flags.json - not found');
            return;
        }

        $this->addFlags($flags);
    }

    private function getData(): array
    {
        return json_decode(file_get_contents(__DIR__.'/data/flags.json'), true, 512, JSON_THROW_ON_ERROR);
    }

    private function handleData(array $data): array
    {
        return [$data];
    }

    private function addFlags(array $flags): void
    {
        collect($flags)->each(function (array $flagData): void {
            [$flagData] = $this->handleData($flagData);

            $this->addFlag($flagData);
        });
    }

    private function addFlag(array $flagData): ProductFlag
    {
        return ProductFlag::query()->create($flagData);
    }
}
