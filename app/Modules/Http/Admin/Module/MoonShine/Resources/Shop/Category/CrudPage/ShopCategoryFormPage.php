<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources\Shop\Category\CrudPage;

use Http\Admin\Module\Dictionaries\AdminHttpDictionary;
use Http\Admin\Module\MoonShine\Pages\Crud\AbstractFormPageWithParent;
use Media\Default\Module\Enums\FileType;
use MoonShine\EasyMde\Fields\Markdown;
use MoonShine\Laravel\Fields\Slug;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Components\Layout\Column;
use MoonShine\UI\Components\Layout\Grid;
use MoonShine\UI\Fields\File;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;
use Shop\Category\Module\Dictionaries\CategoryDictionary;

class ShopCategoryFormPage extends AbstractFormPageWithParent
{
    protected function fields(): iterable
    {
        return [
            ...parent::fields(),

            Box::make([
                Grid::make([
                    Column::make([
                        Text::make(
                            $this->generateFieldLang(CategoryDictionary::FIELD_TITLE),
                            column: CategoryDictionary::FIELD_TITLE
                        )
                            ->required()
                            ->reactive(),
                    ], colSpan: 9),
                    Column::make([
                        Slug::make(
                            column: CategoryDictionary::FIELD_SLUG
                        )
                            ->from(CategoryDictionary::FIELD_TITLE)
                            ->placeholder($this->generateFieldLang(
                                CategoryDictionary::FIELD_SLUG,
                                AdminHttpDictionary::FIELD_ATTRIBUTE_PLACEHOLDER
                            ))
                            ->live(),
                    ], colSpan: 3)->style('padding-top: 1.8rem'),
                ]),

                Textarea::make(
                    $this->generateFieldLang(CategoryDictionary::FIELD_ANNOTATION),
                    column: CategoryDictionary::FIELD_ANNOTATION
                )->style('min-height: 86px;'),
            ]),
            Box::make([
                Markdown::make(
                    $this->generateFieldLang(CategoryDictionary::FIELD_DESCRIPTION),
                    column: CategoryDictionary::FIELD_DESCRIPTION
                )
                    ->hint($this->generateFieldLang(
                        CategoryDictionary::FIELD_DESCRIPTION,
                        AdminHttpDictionary::FIELD_ATTRIBUTE_HINT
                    )),

                File::make(column: CategoryDictionary::FIELD_TEMP_DESCRIPTION_FILE)
                    ->hint($this->generateFieldLang(
                        CategoryDictionary::FIELD_TEMP_DESCRIPTION_FILE,
                        AdminHttpDictionary::FIELD_ATTRIBUTE_HINT
                    ))
                    ->allowedExtensions([FileType::MD->value, FileType::TXT->value])
                    ->disabled() // TODO: remove this line after implementing the file upload
                    ->canSee(fn (): bool => ! $this->getResource()?->getItemID()),
            ]),
        ];
    }
}
