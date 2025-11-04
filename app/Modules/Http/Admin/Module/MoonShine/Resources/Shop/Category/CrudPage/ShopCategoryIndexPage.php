<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources\Shop\Category\CrudPage;

use Http\Admin\Module\MoonShine\Pages\Crud\AbstractIndexPage;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use Shop\Category\Module\Dictionaries\CategoryDictionary;
use Shop\Product\Module\Dictionaries\ProductDictionary;

class ShopCategoryIndexPage extends AbstractIndexPage
{
    protected function fields(): iterable
    {
        // dd($this->getResource()->getItems()->toArray());

        return [
            ID::make(column: CategoryDictionary::FIELD_ID)->sortable(),

            Text::make(
                $this->generateFieldLang(ProductDictionary::FIELD_TITLE),
                column: ProductDictionary::FIELD_TITLE
            )->sortable(),
        ];
    }
}
