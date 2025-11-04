<?php

declare(strict_types=1);

namespace Default\Component\Module\Services\Contracts;

use Default\Component\Module\Data\ComponentGroup\ChangeStatusComponentGroupData;
use Default\Component\Module\Data\ComponentGroup\UpdateComponentGroupData;
use Default\Component\Module\Entities\ComponentGroup;

interface ComponentGroupServiceContract
{
    public function get(): ComponentGroup;

    public function set(ComponentGroup $componentGroup): self;

    public function refresh(): self;

    public function update(UpdateComponentGroupData $data, bool $refresh = false): self;

    public function delete(): void;

    public function changeStatus(ChangeStatusComponentGroupData $data, bool $refresh = false): self;
}
