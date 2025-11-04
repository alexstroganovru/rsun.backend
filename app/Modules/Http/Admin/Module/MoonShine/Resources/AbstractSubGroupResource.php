<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources;

use Http\Admin\Module\Dictionaries\AdminHttpDictionary;
use Http\Admin\Module\Enums\Contracts\SubgroupEnumContract;

abstract class AbstractSubGroupResource extends AbstractGroupResource
{
    public SubgroupEnumContract $subgroup;

    abstract public function getService();

    public function getSubgroup(): SubgroupEnumContract
    {
        return $this->subgroup;
    }

    public function getTitle(): string
    {
        return __(sprintf(
            AdminHttpDictionary::PATTERN_SUB_RESOURCE_TITLE,
            $this->getGroup()->getSlug(),
            $this->getSubgroup()->getSlug(),
        ));
    }
}
