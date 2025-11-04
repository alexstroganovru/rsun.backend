<?php

declare(strict_types=1);

namespace Warehouse\Product\Database\Seeders;

use App\Enums\CurrencyEnum;
use Arr;
use Illuminate\Database\Seeder;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;
use Str;
use Throwable;
use Warehouse\Default\Module\Dictionaries\WarehouseDictionary;
use Warehouse\Default\Module\Entities\Warehouse;
use Warehouse\Product\Module\Dictionaries\WarehouseProductDictionary;

class AddDefaultWarehouseProductsSeeder extends Seeder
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
            $this->command->warn('File products.json - not found');
            return;
        }

        collect($warehouses)->each(function (array $warehouseData): void {
            [$warehouseTitle, $products] = $this->handleData($warehouseData);

            $warehouse = Warehouse::query()->where(WarehouseDictionary::FIELD_TITLE, $warehouseTitle)
                ->firstOrFail();

            collect($products)->each(fn (array $productData) => $this->createProduct($warehouse, $productData));
        });
    }

    private function getData(): array
    {
        return json_decode(file_get_contents(__DIR__.'/data/products.json'), true, 512, JSON_THROW_ON_ERROR);
    }

    private function handleData(array $data): array
    {
        $warehouseTitle = Arr::get($data, 'warehouse');
        $products = Arr::get($data, 'products', []);

        return [$warehouseTitle, $products];
    }

    // ---

    private function createProduct(Warehouse $warehouse, array $productData): void
    {
        $product = Product::query()->where(ProductDictionary::FIELD_ARTICLE, Arr::get($productData,
            WarehouseProductDictionary::FIELD_IDENTIFIER))->first();

        $warehouse->productList()->create([
            ProductDictionary::FIELD_RELATION_ID => $product?->getKey(),

            WarehouseProductDictionary::FIELD_IDENTIFIER => Arr::get($productData, WarehouseProductDictionary::FIELD_IDENTIFIER, ($product->article ?? Str::random(10))),

            WarehouseProductDictionary::FIELD_TITLE => Arr::get($productData, WarehouseProductDictionary::FIELD_TITLE,
                ($product->title ?? fake()->sentence)),

            WarehouseProductDictionary::FIELD_PRICE => Arr::get($productData, WarehouseProductDictionary::FIELD_PRICE,
                ($product->price ?? random_int(100, 1000))),
            WarehouseProductDictionary::FIELD_CURRENCY => Arr::get($productData, WarehouseProductDictionary::FIELD_CURRENCY,
                ($product->currency ?? CurrencyEnum::RUB)),

            WarehouseProductDictionary::FIELD_QUANTITY => Arr::get($productData, WarehouseProductDictionary::FIELD_QUANTITY, 0),
        ]);
    }
}
