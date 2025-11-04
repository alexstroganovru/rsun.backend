<?php

declare(strict_types=1);

namespace Shop\Brand\database\seeders;

use App\Dictionaries\ModelDictionary;
use Arr;
use Illuminate\Database\Seeder;
use Shop\Brand\Module\Dictionaries\BrandDictionary;
use Shop\Brand\Module\Entities\Brand;
use Throwable;

class AddDefaultBrandsSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        try {
            $brands = $this->getData();
        } catch (Throwable $e) {
            report($e);
            $this->command->warn('File brands.json - not found');
            return;
        }

        $this->addBrands($brands);
    }

    private function getData(): array
    {
        return json_decode(file_get_contents(__DIR__.'/data/brands.json'), true, 512, JSON_THROW_ON_ERROR);
    }

    private function handleData(array $data, ?Brand $parent = null): array
    {
        $parent !== null && $data[BrandDictionary::FIELD_PARENT_ID] = $parent->getKey();

        $children = Arr::get($data, ModelDictionary::FIELD_CHILDREN, []);
        unset($data[ModelDictionary::FIELD_CHILDREN]);

        return [$data, $children];
    }

    // ---

    private function addBrands(array $brands, ?Brand $parent = null): void
    {
        collect($brands)->each(function (array $brandData) use ($parent): Brand {
            [$brandData, $children] = $this->handleData($brandData, $parent);

            $brand = $this->createBrand($brandData);

            ! blank($children) && $this->addBrands($children, $brand);

            return $brand;
        });
    }

    private function createBrand(array $brandData): Brand
    {
        return Brand::query()->create($brandData);
    }
}
