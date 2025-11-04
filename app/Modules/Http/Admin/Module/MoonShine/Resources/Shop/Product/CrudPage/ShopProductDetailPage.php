<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources\Shop\Product\CrudPage;

use App\Enums\CurrencyEnum;
use Http\Admin\Module\MoonShine\Pages\Crud\AbstractDetailPage;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Components\Tabs;
use MoonShine\UI\Components\Tabs\Tab;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;

class ShopProductDetailPage extends AbstractDetailPage
{
    protected function fields(): iterable
    {
        $currencyList = collect(CurrencyEnum::cases())
            ->mapWithKeys(static fn (CurrencyEnum $currency) => [$currency->name => $currency->value])
            ->toArray();

        return [
            Box::make([
                Tabs::make([
                    Tab::make(__('admin.tabs.main'), [
                        ID::make()->sortable(),

                        Text::make(__('admin.fields.title'), 'title'),

                        Text::make(__('admin.fields.article'), 'article'),

                        Textarea::make(__('admin.fields.annotation'), 'annotation'),

                        Textarea::make(__('admin.fields.description'), 'description')
                            ->hint(__('admin.hints.markdown_supported')),

                        Textarea::make(__('admin.fields.specification'), 'specification')
                            ->hint(__('admin.hints.markdown_supported')),
                    ]),

                    Tab::make(__('admin.tabs.settings'), [
                        Number::make(__('admin.fields.price'), 'price'),

                        Select::make(__('admin.fields.currency'), 'currency')
                            ->options(static fn (): array => $currencyList)
                            ->nullable(),

                        Number::make(__('admin.fields.minimal'), 'minimal')
                            ->default(1),

                        Text::make(__('admin.fields.unit'), 'unit'),

                        Text::make(__('admin.fields.variant'), 'variant'),
                    ]),

                    Tab::make(__('admin.tabs.relations'), [
                        Text::make(__('admin.fields.category'), 'category.title')
                            ->readonly(),

                        Text::make(__('admin.fields.brand'), 'brand.title')
                            ->readonly(),
                    ]),

                    Tab::make(__('admin.tabs.dates'), [
                        Date::make(__('admin.fields.created_at'), 'created_at')
                            ->format('d.m.Y H:i')
                            ->readonly(),

                        Date::make(__('admin.fields.updated_at'), 'updated_at')
                            ->format('d.m.Y H:i')
                            ->readonly(),
                    ]),
                ]),
            ]),
        ];
    }
}
