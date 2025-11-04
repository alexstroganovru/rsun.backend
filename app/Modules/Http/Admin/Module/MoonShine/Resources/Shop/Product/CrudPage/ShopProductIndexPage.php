<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources\Shop\Product\CrudPage;

use Http\Admin\Module\MoonShine\Pages\Crud\AbstractIndexPage;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use MoonShine\Contracts\UI\TableBuilderContract;
use MoonShine\UI\Components\Table\TableBuilder;
use MoonShine\UI\Fields\Text;
use Shop\Product\Module\Dictionaries\ProductDictionary;

class ShopProductIndexPage extends AbstractIndexPage
{
    protected bool $hasChildren = true;

    protected function fields(): iterable
    {
        return [
            Text::make(
                $this->generateFieldLang(ProductDictionary::FIELD_ARTICLE),
                column: ProductDictionary::FIELD_ARTICLE
            )->sortable(),

            // Text::make(
            //     $this->generateFieldLang(CategoryDictionary::FIELD_TITLE),
            //     column: ProductDictionary::RELATIONSHIP_CATEGORY.'.'.CategoryDictionary::FIELD_TITLE
            // ),

            Text::make(
                $this->generateFieldLang(ProductDictionary::FIELD_VARIANT),
                column: ProductDictionary::FIELD_VARIANT
            ),

            Text::make(
                $this->generateFieldLang(ProductDictionary::FIELD_TITLE),
                column: ProductDictionary::FIELD_TITLE
            ),

            // Preview::make(__('admin.fields.category'), 'category.title'),

            // Preview::make(__('admin.fields.brand'), 'brand.title'),

            // Number::make(__('admin.fields.in_stock'), 'inStock')
            //     ->readonly(),

            // Date::make(__('admin.fields.created_at'), 'created_at')
            //     ->format('d.m.Y H:i')
            //     ->sortable(),
        ];
    }

    protected function childFields(): iterable
    {
        return [
            Text::make(
                $this->generateFieldLang(ProductDictionary::FIELD_ARTICLE),
                column: ProductDictionary::FIELD_ARTICLE
            )->sortable(),

            Text::make(
                $this->generateFieldLang(ProductDictionary::FIELD_VARIANT),
                column: ProductDictionary::FIELD_VARIANT
            ),

            Text::make(
                $this->generateFieldLang(ProductDictionary::FIELD_TITLE),
                column: ProductDictionary::FIELD_TITLE
            ),

            // Preview::make(__('admin.fields.category'), 'category.title'),

            // Preview::make(__('admin.fields.brand'), 'brand.title'),

            // Number::make(__('admin.fields.in_stock'), 'inStock')
            //     ->readonly(),

            // Date::make(__('admin.fields.created_at'), 'created_at')
            //     ->format('d.m.Y H:i')
            //     ->sortable(),
        ];
    }

    protected function createRootTable(iterable $items): TableBuilder
    {
        return parent::createRootTable($items)
            ->tdAttributes(static fn (?DataWrapperContract $data, int $row, int $cell): array => [
                'style' => match ($cell) {
                    3 => 'width: 100%',
                    default => '',
                },
            ]);
    }

    protected function createChildrenTable(iterable $items): TableBuilderContract
    {
        return parent::createChildrenTable($items)
            ->tdAttributes(static fn (?DataWrapperContract $data, int $row, int $cell): array => [
                'style' => match ($cell) {
                    3 => 'width: 100%',
                    default => '',
                },
            ]);
    }
}
