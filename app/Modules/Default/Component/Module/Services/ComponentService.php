<?php

declare(strict_types=1);

namespace Default\Component\Module\Services;

use Default\Component\Module\Actions\ChangeStatusComponentAction;
use Default\Component\Module\Actions\DeleteComponentAction;
use Default\Component\Module\Actions\UpdateComponentAction;
use Default\Component\Module\Data\Component\ChangeStatusComponentData;
use Default\Component\Module\Data\Component\UpdateComponentData;
use Default\Component\Module\Entities\Component;
use Default\Component\Module\Repositories\Contracts\ComponentRepositoryContract;
use Default\Component\Module\Services\Contracts\ComponentServiceContract;

final class ComponentService extends AbstractService implements ComponentServiceContract
{
    private Component $component;

    public function __construct(
        Component $component,
        private readonly ComponentRepositoryContract $repository,
    ) {
        $this->set($component);
    }

    public function get(): Component
    {
        return $this->component;
    }

    public function set(Component $component): self
    {
        $this->component = $this->repository->load($component);

        return $this;
    }

    public function refresh(): self
    {
        $this->component = $this->repository->fresh($this->component);

        return $this;
    }

    public function update(UpdateComponentData $data, bool $refresh = false): self
    {
        (new UpdateComponentAction($this->component, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    public function delete(): void
    {
        (new DeleteComponentAction($this->component))->handle();
    }

    public function changeStatus(ChangeStatusComponentData $data, bool $refresh = false): self
    {
        (new ChangeStatusComponentAction($this->component, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }
}
