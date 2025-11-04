<?php

declare(strict_types=1);

namespace Default\Component\Module\Services;

use Default\Component\Module\Entities\ComponentGroup;
use Default\Component\Module\Services\Contracts\ComponentGroupServiceContract;

final class ComponentGroupServiceFactory
{
    private ComponentGroup $componentGroup;

    public function withModel(ComponentGroup $componentGroup): self
    {
        $this->componentGroup = $componentGroup;

        return $this;
    }

    public function make(): ComponentGroupServiceContract
    {
        return new ComponentGroupService($this->componentGroup, ComponentGroupManager::repository());
        /*
        return app()->make(ComponentGroupServiceContract::class, [
            'component' => $this->componentGroup,
            'repository' => ComponentGroupManager::repository(),
        ]);
        // FIXME: NOT IDEAS WHY NOT WORKING
        */
    }
}
