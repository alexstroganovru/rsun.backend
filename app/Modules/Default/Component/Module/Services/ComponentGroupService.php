<?php

declare(strict_types=1);

namespace Default\Component\Module\Services;

use Default\Component\Module\Actions\ChangeStatusComponentGroupAction;
use Default\Component\Module\Actions\DeleteComponentGroupAction;
use Default\Component\Module\Actions\UpdateComponentGroupAction;
use Default\Component\Module\Data\ComponentGroup\ChangeStatusComponentGroupData;
use Default\Component\Module\Data\ComponentGroup\UpdateComponentGroupData;
use Default\Component\Module\Entities\ComponentGroup;
use Default\Component\Module\Repositories\Contracts\ComponentGroupRepositoryContract;
use Default\Component\Module\Services\Contracts\ComponentGroupServiceContract;

final class ComponentGroupService extends AbstractService implements ComponentGroupServiceContract
{
    private ComponentGroup $componentGroup;

    public function __construct(
        ComponentGroup $componentGroup,
        private readonly ComponentGroupRepositoryContract $repository,
    ) {
        $this->set($componentGroup);
    }

    public function get(): ComponentGroup
    {
        return $this->componentGroup;
    }

    public function set(ComponentGroup $componentGroup): self
    {
        $this->componentGroup = $this->repository->load($componentGroup);

        return $this;
    }

    public function refresh(): self
    {
        $this->componentGroup = $this->repository->fresh($this->componentGroup);

        return $this;
    }

    public function update(UpdateComponentGroupData $data, bool $refresh = false): self
    {
        (new UpdateComponentGroupAction($this->componentGroup, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    public function delete(): void
    {
        (new DeleteComponentGroupAction($this->componentGroup))->handle();
    }

    public function changeStatus(ChangeStatusComponentGroupData $data, bool $refresh = false): self
    {
        (new ChangeStatusComponentGroupAction($this->componentGroup, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }
}
