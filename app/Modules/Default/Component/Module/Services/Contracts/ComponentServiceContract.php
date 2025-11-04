<?php

declare(strict_types=1);

namespace Default\Component\Module\Services\Contracts;

use Default\Component\Module\Data\Component\ChangeStatusComponentData;
use Default\Component\Module\Data\Component\UpdateComponentData;
use Default\Component\Module\Entities\Component;

interface ComponentServiceContract
{
    public function get(): Component;

    public function set(Component $component): self;

    public function refresh(): self;

    public function update(UpdateComponentData $data, bool $refresh = false): self;

    public function delete(): void;

    public function changeStatus(ChangeStatusComponentData $data, bool $refresh = false): self;
}
