<?php

declare(strict_types=1);

namespace Shop\Product\Database\Seeders;

use App\Dictionaries\ModelDictionary;
use Arr;
use Default\Url\Module\Dictionaries\UrlDictionary;
use Illuminate\Database\Seeder;
use Shop\Brand\Module\Dictionaries\BrandDictionary;
use Shop\Brand\Module\Entities\Brand;
use Shop\Category\Module\Dictionaries\CategoryDictionary;
use Shop\Category\Module\Entities\Category;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Dictionaries\ProductFlagDictionary;
use Shop\Product\Module\Dictionaries\ProductSpecificationDictionary;
use Shop\Product\Module\Dictionaries\ProductSpecificationValueDictionary;
use Shop\Product\Module\Entities\Flag\ProductFlag;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Entities\Specification\ProductSpecification;
use Shop\Product\Module\Enums\ProductStatusEnum;
use Throwable;

class AddDefaultProductsSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        try {
            $products = $this->getData();
        } catch (Throwable $e) {
            report($e);
            $this->command->warn('File products.json - not found');
            return;
        }

        $this->addProducts($products);
    }

    private function getData(): array
    {
        return json_decode(file_get_contents(__DIR__.'/data/products.json'), true, 512, JSON_THROW_ON_ERROR);
    }

    private function handleData(array $data, ?Product $parent = null): array
    {
        $parent !== null && $data[ProductDictionary::FIELD_PARENT_ID] = $parent->getKey();

        $category = Arr::get($data, ProductDictionary::RELATIONSHIP_CATEGORY, []);
        $brand = Arr::get($data, ProductDictionary::RELATIONSHIP_BRAND, []);

        $flagList = Arr::get($data, 'flags', []);
        $specificationList = Arr::get($data, 'specifications', []);

        $children = Arr::get($data, ModelDictionary::FIELD_CHILDREN, []);

        unset(
            $data[ProductDictionary::RELATIONSHIP_CATEGORY],
            $data[ProductDictionary::RELATIONSHIP_BRAND],
            $data['flags'],
            $data['specifications'],
            $data[ModelDictionary::FIELD_CHILDREN]
        );

        return [$data, $category, $brand, $flagList, $specificationList, $children];
    }

    private function addProducts(array $products, ?Product $parent = null): void
    {
        collect($products)->each(function (array $productData) use ($parent): void {
            [$productData, $categoryTitle, $brandTitle, $flagList, $specificationList, $children] =
                $this->handleData($productData, $parent);

            $product = $this->createProduct($productData, $categoryTitle);

            ! blank($brandTitle) && $this->addBrand($product, $brandTitle);

            ! blank($flagList) && $this->addFlagList($product, $flagList);

            ! blank($specificationList) && $this->addSpecificationList($product, $specificationList);

            ! blank($children) && $this->addProducts($children, $product);
        });
    }

    private function createProduct(array $productData, ?string $categoryTitle = null): Product
    {
        if (blank($categoryTitle)) {
            $product = Product::query()->create($productData);
        } else {
            $categoryTitleArray = explode('::', $categoryTitle);

            if (count($categoryTitleArray) === 1) {
                $category = Category::query()
                    ->where(CategoryDictionary::FIELD_TITLE, $categoryTitle)
                    ->firstOrFail();
            } else {
                /** @var Category $parentCategory */
                $parentCategory = Category::query()
                    ->where(CategoryDictionary::FIELD_TITLE, $categoryTitleArray[0])
                    ->firstOrFail();
                $category = Category::query()
                    ->where(CategoryDictionary::FIELD_TITLE, $categoryTitleArray[1])
                    ->where(CategoryDictionary::FIELD_PARENT_ID, $parentCategory->getKey())
                    ->firstOrFail();
            }

            $product = $category->productList()->create($productData);
        }

        $product->forceFill([ProductDictionary::FIELD_STATUS => ProductStatusEnum::ONLINE])->save();

        return $product;
    }

    private function addBrand(Product $product, string $brandTitle): void
    {
        if (str($brandTitle)->isUuid()) {
            $brand = Brand::query()->find($brandTitle);
        } else {
            $brand = Brand::query()->where(BrandDictionary::FIELD_TITLE, $brandTitle)->first();
        }

        $brand && $product->update([BrandDictionary::FIELD_RELATION_ID => $brand->getKey()]);
    }

    private function addFlagList(Product $product, array $flagList): void
    {
        collect($flagList)->each(static function (string $flagTitle) use ($product): void {
            $flag = ProductFlag::query()
                ->where(ProductFlagDictionary::FIELD_TITLE, $flagTitle)
                ->orWhere(UrlDictionary::FIELD_SLUG, $flagTitle)
                ->first();

            $flag && $product->flagList()->attach($flag);
        });
    }

    private function addSpecificationList(Product $product, array $specifications): void
    {
        foreach ($specifications as $specificationTitle => $specificationValue) {
            $specification = $this->firstOrCreateSpecification($specificationTitle);

            $specification && $product->specificationList()->create([
                ProductSpecificationDictionary::FIELD_RELATION_ID => $specification->getKey(),
                ProductSpecificationValueDictionary::FIELD_VALUE => $specificationValue,
            ]);
        }
    }

    private function firstOrCreateSpecification(string $specificationData): ProductSpecification
    {
        return ProductSpecification::query()->firstOrCreate([
            ProductSpecificationDictionary::FIELD_TITLE => $specificationData,
        ]);
    }
}
