<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources\Shop\Product\CrudPage;

use App\Enums\CurrencyEnum;
use Http\Admin\Module\Dictionaries\AdminHttpDictionary;
use Http\Admin\Module\MoonShine\Pages\Crud\AbstractFormPageWithParent;
use Http\Admin\Module\Services\Contracts\Shop\AdminShopHttpServiceContract;
use Illuminate\Support\Collection;
use Media\Default\Module\Enums\FileType;
use MoonShine\EasyMde\Fields\Markdown;
use MoonShine\Support\DTOs\Select\Option;
use MoonShine\Support\DTOs\Select\OptionGroup;
use MoonShine\Support\DTOs\Select\Options;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Components\Layout\Column;
use MoonShine\UI\Components\Layout\Grid;
use MoonShine\UI\Fields\File;
use MoonShine\UI\Fields\Hidden;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;
use Shop\Brand\Module\Dictionaries\BrandDictionary;
use Shop\Brand\Module\Entities\Brand;
use Shop\Brand\Module\Exceptions\Entity\Brand\BrandNotFound;
use Shop\Category\Module\Dictionaries\CategoryDictionary;
use Shop\Category\Module\Entities\Category;
use Shop\Category\Module\Exceptions\Entity\Category\CategoryNotFound;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;

class ShopProductFormPage extends AbstractFormPageWithParent
{
    protected function fields(): iterable
    {
        $category = $this->getCategory() ?? $this->getParentCategory();
        $brand = $this->getBrand() ?? $this->getParentBrand();

        return [
            ...parent::fields(),

            ...($this->getParent() !== null && $category !== null ? [
                Hidden::make(column: CategoryDictionary::FIELD_RELATION_ID)
                    ->setValue($category->getKey()),
            ] : []),

            Grid::make([
                Column::make([
                    Box::make([]),
                ], colSpan: 4),
                Column::make([
                    Box::make([]),
                ], colSpan: 8),
            ]),

            Grid::make([
                Column::make([
                    Box::make([
                        Grid::make([
                            Column::make([
                                Text::make(
                                    $this->generateFieldLang(ProductDictionary::FIELD_TITLE),
                                    column: ProductDictionary::FIELD_TITLE
                                )->required(),
                            ], colSpan: 9),
                            Column::make([
                                Text::make(
                                    $this->generateFieldLang(ProductDictionary::FIELD_VARIANT),
                                    column: ProductDictionary::FIELD_VARIANT
                                ),
                            ], colSpan: 3),
                        ]),
                        Textarea::make(
                            $this->generateFieldLang(ProductDictionary::FIELD_ANNOTATION),
                            column: ProductDictionary::FIELD_ANNOTATION
                        )->style('min-height: 90px;'),
                    ]),
                    Box::make([
                        Grid::make([
                            Column::make([
                                Select::make(
                                    $this->generateFieldLang(CategoryDictionary::FIELD_RELATION_ID),
                                    column: CategoryDictionary::FIELD_RELATION_ID
                                )
                                    ->placeholder($this->generateFieldLang(
                                        CategoryDictionary::FIELD_RELATION_ID,
                                        AdminHttpDictionary::FIELD_ATTRIBUTE_PLACEHOLDER
                                    ))
                                    ->when(
                                        $this->getParent() === null,
                                        fn (Select $select) => $select
                                            ->options($this->selectOptionsCategoryTree($category))
                                            ->required()
                                    )
                                    ->when(
                                        $this->getParent() !== null,
                                        fn (Select $select) => $select
                                            ->options($this->selectOptionsCategoryOne($category))
                                            ->nullable()
                                            ->readonly()
                                            ->disabled()
                                            ->default($category?->getKey())
                                    )
                                    ->searchable(),
                            ], colSpan: 7),
                            Column::make([
                                Select::make(
                                    $this->generateFieldLang(BrandDictionary::FIELD_RELATION_ID),
                                    column: BrandDictionary::FIELD_RELATION_ID
                                )
                                    ->placeholder($this->generateFieldLang(
                                        BrandDictionary::FIELD_RELATION_ID,
                                        AdminHttpDictionary::FIELD_ATTRIBUTE_PLACEHOLDER
                                    ))
                                    ->when(
                                        $this->getParent() === null,
                                        fn (Select $select) => $select
                                            ->options($this->selectOptionsBrandTree($brand))
                                    )
                                    ->when(
                                        $this->getParent() !== null,
                                        fn (Select $select) => $select
                                            ->options($this->selectOptionsBrandOne($brand))
                                            ->readonly()
                                            ->disabled()
                                            ->default($brand?->getKey())
                                    )
                                    ->nullable()
                                    ->searchable(),
                            ], colSpan: 5),
                        ])->gap(12),
                    ]),
                ], colSpan: 8),
                Column::make([
                    Box::make([
                        Text::make(
                            $this->generateFieldLang(ProductDictionary::FIELD_ARTICLE),
                            column: ProductDictionary::FIELD_ARTICLE
                        ),
                        Grid::make([
                            Column::make([
                                Number::make(
                                    $this->generateFieldLang(ProductDictionary::FIELD_PRICE),
                                    column: ProductDictionary::FIELD_PRICE
                                )->min(0),
                            ], colSpan: 7),
                            Column::make([
                                Select::make(
                                    $this->generateFieldLang(ProductDictionary::FIELD_CURRENCY),
                                    column: ProductDictionary::FIELD_CURRENCY
                                )
                                    ->options($this->selectOptionsCurrencyList())
                                    ->when(
                                        $this->getParent() === null,
                                        static fn (Select $select) => $select->default(CurrencyEnum::default()->value)
                                    )
                                    ->when(
                                        $this->getParent() !== null,
                                        static fn (Select $select) => $select->default($category?->getKey())
                                            ->readonly()
                                            ->disabled()
                                    )
                                    ->searchable()
                                    ->disabled(),
                            ], colSpan: 5),
                        ]),

                        Grid::make([
                            Column::make([
                                Select::make(
                                    $this->generateFieldLang(ProductDictionary::FIELD_UNIT),
                                    column: ProductDictionary::FIELD_UNIT
                                )
                                    ->async(function (): void {
                                        $categoryId = $this->getParent()?->getCategoryId() ??
                                            $this->getCore()->getRequest()->get(CategoryDictionary::FIELD_RELATION_ID);
                                        /*
                                        dd(
                                            $this->getCore()->getRequest()->getAll()->toArray(),

                                            $categoryId,
                                        );
                                        */
                                    })
                                    ->asyncOnInit()
                                    ->nullable()
                                    ->searchable(),
                            ], colSpan: 9),
                        ]),
                        Grid::make([
                            Column::make([
                                Number::make(
                                    $this->generateFieldLang(ProductDictionary::FIELD_MINIMAL),
                                    column: ProductDictionary::FIELD_MINIMAL
                                )->default(1)->min(0),
                            ], colSpan: 6),
                        ]),
                    ]),
                ], colSpan: 4),
            ]),

            Grid::make([
                Column::make([
                    Box::make([
                        Markdown::make(
                            $this->generateFieldLang(ProductDictionary::FIELD_DESCRIPTION),
                            column: ProductDictionary::FIELD_DESCRIPTION
                        )
                            ->hint($this->generateFieldLang(
                                ProductDictionary::FIELD_DESCRIPTION,
                                AdminHttpDictionary::FIELD_ATTRIBUTE_HINT
                            )),

                        File::make(column: ProductDictionary::FIELD_TEMP_DESCRIPTION_FILE)
                            ->hint($this->generateFieldLang(
                                ProductDictionary::FIELD_TEMP_DESCRIPTION_FILE,
                                AdminHttpDictionary::FIELD_ATTRIBUTE_HINT
                            ))
                            ->allowedExtensions([FileType::MD->value, FileType::TXT->value])
                            ->disabled() // TODO: remove this line after implementing the file upload
                            ->canSee(fn (): bool => ! $this->getResource()?->getItemID()),
                    ]),
                ], colSpan: 7),
                Column::make([
                    Box::make($this->getParent() === null ? [
                        // ---
                    ] : [
                        // ----
                    ]),
                ], colSpan: 5),
            ]),
        ];
    }

    protected function rules(?Product $item = null): array
    {
        return [
            'article' => ['nullable', 'string', 'max:255'],
            'variant' => ['nullable', 'string', 'max:255'],

            'title' => ['required', 'string', 'min:3', 'max:255'],
            'annotation' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],

            'specification' => ['nullable', 'string'],

            'price' => ['required', 'integer', 'min:0'],
            'currency' => ['nullable', 'string'],

            'minimal' => ['required', 'integer', 'min:1'],
            'unit' => ['nullable', 'string', 'max:50'],

            'category_id' => ['nullable', 'uuid', 'exists:shop_categories,id'],
            'brand_id' => ['nullable', 'uuid', 'exists:shop_brands,id'],
        ];
    }

    // ---

    private function selectOptionsCurrencyList(): array|Options
    {
        return collect(CurrencyEnum::cases())
            ->mapWithKeys(static fn (CurrencyEnum $currency): array => [
                $currency->value => __(sprintf(AdminHttpDictionary::PATTERN_DEFAULT_CURRENCY, $currency->getSlug())),
            ])
            ->toArray();
    }

    // ---

    private function getCategory(): ?Category
    {
        /** @var null|Product $product */
        $product = $this->getResource()->getItem();
        if (! $product || $product->getCategoryId() === null) {
            return null;
        }

        try {
            /** @var AdminShopHttpServiceContract $service */
            $service = $this->getResource()->getService();

            return $service->getCategory($product->getCategoryId());
        } catch (CategoryNotFound) {
            return null;
        }
    }

    private function getParentCategory(): ?Category
    {
        /** @var null|Product $parent */
        $parent = $this->getParent();
        if (! $parent || $parent->getCategoryId() === null) {
            return null;
        }

        try {
            /** @var AdminShopHttpServiceContract $service */
            $service = $this->getResource()->getService();

            return $service->getCategory($parent->getCategoryId());
        } catch (CategoryNotFound) {
            return null;
        }
    }

    private function selectOptionsCategoryTree(?Category $activeCategory = null): Options
    {
        /** @var AdminShopHttpServiceContract $service */
        $service = $this->getResource()->getService();

        $categoryList = [];

        $traverse = static function (Collection $categories, string $prefix = '—') use ($activeCategory, &$categoryList): void {
            $categories->each(function (Category $category) use ($prefix, $activeCategory, &$categoryList): void {
                $subcategoryList = [];

                $category->children->each(function (Category $child) use ($prefix, $activeCategory, &$subcategoryList): void {
                    $traverseChildren = static function (Category $node, int $depth = 1) use ($prefix, $activeCategory, &$traverseChildren, &$subcategoryList): void {
                        $subcategoryList[] = new Option(
                            label: sprintf(
                                '%s %s',
                                str_repeat($prefix, $depth),
                                $node->getAttribute(CategoryDictionary::FIELD_TITLE)
                            ),
                            value: $node->getKey(),
                            selected: $node->getKey() === $activeCategory?->getKey()
                        );

                        $node->children->each(fn (Category $subNode) => $traverseChildren($subNode, $depth + 1));
                    };

                    $traverseChildren($child);
                });

                $categoryList[] = new OptionGroup(
                    label: $category->getAttribute(CategoryDictionary::FIELD_TITLE),
                    values: new Options($subcategoryList),
                );
            });
        };

        $traverse($service->getCategoryList()->getCollection());

        return new Options($categoryList);
    }

    private function selectOptionsCategoryOne(?Category $activeCategory = null): Options
    {
        return new Options([
            $activeCategory ? new Option(
                label: $activeCategory->getAttribute(CategoryDictionary::FIELD_TITLE),
                value: $activeCategory->getKey(),
                selected: true
            ) : new Option(
                label: 'No category',  // TODO: add translation
                value: '0',
                selected: true
            ),
        ]);
    }

    // ---

    private function getBrand(): ?Brand
    {
        /** @var null|Product $product */
        $product = $this->getResource()->getItem();
        if (! $product || $product->getBrandId() === null) {
            return null;
        }

        try {
            /** @var AdminShopHttpServiceContract $service */
            $service = $this->getResource()->getService();

            return $service->getBrand($product->getBrandId());
        } catch (BrandNotFound) {
            return null;
        }
    }

    private function getParentBrand(): ?Brand
    {
        /** @var null|Product $parent */
        $parent = $this->getParent();
        if (! $parent || $parent->getBrandId() === null) {
            return null;
        }

        try {
            /** @var AdminShopHttpServiceContract $service */
            $service = $this->getResource()->getService();

            return $service->getBrand($parent->getBrandId());
        } catch (BrandNotFound) {
            return null;
        }
    }

    private function selectOptionsBrandTree(?Brand $activeBrand = null): Options
    {
        /** @var AdminShopHttpServiceContract $service */
        $service = $this->getResource()->getService();

        $brandList = [];

        return new Options($brandList);
    }

    private function selectOptionsBrandOne(?Brand $activeBrand = null): Options
    {
        return new Options([
            $activeBrand ? new Option(
                label: $activeBrand->getAttribute(BrandDictionary::FIELD_TITLE),
                value: $activeBrand->getKey(),
                selected: true
            ) : new Option(
                label: 'No brand', // TODO: add translation
                value: '0',
                selected: true
            ),
        ]);
    }
}
