<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Pages\Crud;

use App\Dictionaries\ModelDictionary;
use App\Exceptions\Entity\AbstractEntityNotFound;
use App\Models\AbstractModel;
use Http\Admin\Module\Dictionaries\AdminHttpDictionary;
use MoonShine\UI\Fields\Hidden;

abstract class AbstractFormPageWithParent extends AbstractFormPage
{
    private ?AbstractModel $parent = null;

    private bool $isInitParent = false;

    public function getParent(): ?AbstractModel
    {
        if ($this->isInitParent) {
            return $this->parent;
        }

        $this->isInitParent = true;

        if (! str($parentId = request()->get(ModelDictionary::FIELD_PARENT_ID))->isUuid()) {
            return $this->parent = null;
        }

        try {
            return $this->parent = $this->getResource()->getService()->getOne($parentId);
        } catch (AbstractEntityNotFound) {
            return $this->parent = null;
        }
    }

    public function getTitle(): string
    {
        if ($this->getResource()->getItemID() !== null || $this->getParent() === null) {
            return parent::getTitle();
        }

        return __(sprintf(
            AdminHttpDictionary::PATTERN_RESOURCE_CRUD_TITLE_WITH_PARENT,
            $this->getResource()->getGroup(),
            $this->getResource()->getSubgroup(),
            $this->getType(),
        ), [ModelDictionary::FIELD_PARENT => $this->getParent()->getAttribute(ModelDictionary::FIELD_TITLE)]);
    }

    public function breadcrumbs(array $breadcrumbs): static
    {
        if ($this->getResource()->getItem() !== null || $this->getParent() === null) {
            return parent::breadcrumbs($breadcrumbs);
        }

        return parent::breadcrumbs(
            collect($breadcrumbs)->insertBeforeLast(
                $this->getResource()->getFormPageUrl($this->getParent()->getKey()),
                $this->getParent()->getAttribute(ModelDictionary::FIELD_TITLE)
            )->toArray()
        );
    }

    protected function fields(): iterable
    {
        return [
            Hidden::make(ModelDictionary::FIELD_PARENT_ID)
                ->setValue($this->getParent()?->getKey())
                ->canSee(fn (): bool => ! $this->getResource()?->getItemID()),
        ];
    }
}
