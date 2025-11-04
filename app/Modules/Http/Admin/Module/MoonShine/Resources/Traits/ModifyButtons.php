<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources\Traits;

use Http\Admin\Module\Dictionaries\AdminHttpDictionary;
use MoonShine\Contracts\UI\ActionButtonContract;

trait ModifyButtons
{
    protected function modifyDetailButton(ActionButtonContract $button): ActionButtonContract
    {
        return $button->setLabel($this->getLabelByTranslate(AdminHttpDictionary::BUTTON_SLUG_DETAIL));
    }

    protected function modifyCreateButton(ActionButtonContract $button): ActionButtonContract
    {
        return $button->setLabel($this->getLabelByTranslate(AdminHttpDictionary::BUTTON_SLUG_CREATE));
    }

    protected function modifyEditButton(ActionButtonContract $button): ActionButtonContract
    {
        return $button->setLabel($this->getLabelByTranslate(AdminHttpDictionary::BUTTON_SLUG_EDIT));
    }

    protected function modifyDeleteButton(ActionButtonContract $button): ActionButtonContract
    {
        return $button->setLabel($this->getLabelByTranslate(AdminHttpDictionary::BUTTON_SLUG_DELETE));
    }

    protected function modifyMassDeleteButton(ActionButtonContract $button): ActionButtonContract
    {
        return $button->setLabel($this->getLabelByTranslate(AdminHttpDictionary::BUTTON_SLUG_MASS_DELETE));
    }

    protected function modifyFiltersButton(ActionButtonContract $button): ActionButtonContract
    {
        return $button->setLabel($this->getLabelByTranslate(AdminHttpDictionary::BUTTON_SLUG_FILTERS));
    }

    private function getLabelByTranslate(string $type): string
    {
        return __(sprintf(
            AdminHttpDictionary::PATTERN_SUB_RESOURCE_BUTTONS,
            $this->getGroup()->getSlug(),
            $this->getSubgroup()->getSlug(),
            $type
        ));
    }
}
