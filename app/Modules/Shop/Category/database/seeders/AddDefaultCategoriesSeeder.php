<?php

declare(strict_types=1);

namespace Shop\Category\Database\Seeders;

use App\Dictionaries\ModelDictionary;
use Arr;
use Illuminate\Database\Seeder;
use Shop\Category\Module\Dictionaries\CategoryDictionary;
use Shop\Category\Module\Entities\Category;
use Shop\Product\Module\Dictionaries\ProductSpecificationDictionary;
use Shop\Product\Module\Entities\Specification\ProductSpecification;
use Throwable;

class AddDefaultCategoriesSeeder extends Seeder
{
    public function run(): void
    {
        try {
            $categories = $this->getData();
        } catch (Throwable $e) {
            report($e);
            $this->command->warn('File categories.json - not found');
            return;
        }

        $this->addCategories($categories);
    }

    private function getData(): array
    {
        return json_decode(file_get_contents(__DIR__.'/data/categories.json'), true, 512, JSON_THROW_ON_ERROR);
    }

    private function handleData(array $data, ?Category $parent = null): array
    {
        $parent !== null && $data[CategoryDictionary::FIELD_PARENT_ID] = $parent->getKey();

        $children = Arr::get($data, ModelDictionary::FIELD_CHILDREN, []);
        $specifications = Arr::get($data, 'specifications', []);

        unset($data[ModelDictionary::FIELD_CHILDREN], $data['specifications']);

        return [$data, $specifications, $children];
    }

    // ---

    private function addCategories(array $categories, ?Category $parent = null): void
    {
        collect($categories)->each(function (array $categoryData) use ($parent): Category {
            [$categoryData, $specifications, $children] = $this->handleData($categoryData, $parent);

            $category = $this->createCategory($categoryData);

            ! blank($children) && $this->addCategories($children, $category);

            ! blank($specifications) && $this->addSpecifications($category, $specifications);

            return $category;
        });
    }

    private function createCategory(array $categoryData): Category
    {
        return Category::query()->create($categoryData);
    }

    private function addSpecifications(Category $category, array $specifications): void
    {
        collect($specifications)->each(
            fn (array $specificationData) => $category->specificationList()
                ->attach($this->firstOrCreateSpecification($specificationData))
        );
    }

    private function firstOrCreateSpecification(array $specificationData): ProductSpecification
    {
        return ProductSpecification::query()->firstOrCreate([
            ProductSpecificationDictionary::FIELD_TITLE => Arr::get($specificationData, ProductSpecificationDictionary::FIELD_TITLE),
        ], $specificationData);
    }
}
