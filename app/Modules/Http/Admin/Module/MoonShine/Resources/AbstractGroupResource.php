<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources;

use Http\Admin\Module\Dictionaries\AdminHttpDictionary;
use Http\Admin\Module\Enums\GroupEnum;

abstract class AbstractGroupResource extends AbstractResource
{
    public GroupEnum $group;

    protected bool $cursorPaginate = true;

    public function getGroup(): GroupEnum
    {
        return $this->group;
    }

    public function getTitle(): string
    {
        return __(sprintf(
            AdminHttpDictionary::PATTERN_RESOURCE_TITLE,
            $this->getGroup()->getSlug()
        ));
    }
}
