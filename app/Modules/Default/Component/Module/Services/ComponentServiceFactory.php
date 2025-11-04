<?php

declare(strict_types=1);

namespace Default\Component\Module\Services;

use Default\Component\Module\Entities\Component;
use Default\Component\Module\Services\Contracts\ComponentServiceContract;

final class ComponentServiceFactory
{
    private Component $component;

    public function withModel(Component $component): self
    {
        $this->component = $component;

        return $this;
    }

    public function make(): ComponentServiceContract
    {
        return new ComponentService($this->component, ComponentManager::repository());
        /*
        return app()->make(ComponentServiceContract::class, [
            'component' => $this->component,
            'repository' => ComponentManager::repository(),
        ]);
        // FIXME: NOT IDEAS WHY NOT WORKING
        */
    }
}
