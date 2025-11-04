<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Pages\Crud\Traits;

use Http\Admin\Module\Dictionaries\AdminHttpDictionary;
use Http\Admin\Module\Exceptions\CrudPageTypeNotImplemented;
use Http\Admin\Module\MoonShine\Resources\AbstractCrudGroupResource;
use Http\Admin\Module\MoonShine\Resources\AbstractGroupResource;
use MoonShine\Support\Enums\PageType;

trait CrudPage
{
    public function getTitle(): string
    {
        return __(sprintf(
            AdminHttpDictionary::PATTERN_RESOURCE_CRUD_TITLE,
            $this->getResource()->getGroup()->getSlug(),
            $this->getResource()->getSubgroup()->getSlug(),
            $this->getType()
        ));
    }

    public function getResource(): AbstractGroupResource|AbstractCrudGroupResource
    {
        return parent::getResource();
    }

    protected function getType(): string
    {
        return match ($this->getPageType()) {
            PageType::INDEX => AdminHttpDictionary::PAGE_TYPE_INDEX,
            PageType::DETAIL => AdminHttpDictionary::PAGE_TYPE_DETAIL,

            PageType::FORM => $this->getResource()->getItemID()
                ? AdminHttpDictionary::PAGE_TYPE_FORM_EDIT
                : AdminHttpDictionary::PAGE_TYPE_FORM_ADD,

            default => throw new CrudPageTypeNotImplemented(),
        };
    }

    protected function generateFieldLang(
        string $fieldName,
        string $name = AdminHttpDictionary::FIELD_ATTRIBUTE_LABEL,
        array $replace = []
    ): string {
        return __(sprintf(
            AdminHttpDictionary::PATTERN_SUB_RESOURCE_FIELDS,
            $this->getResource()->getGroup()->getSlug(),
            $this->getResource()->getSubgroup()->getSlug(),
            $fieldName,
            $name
        ), $replace);
    }
}
