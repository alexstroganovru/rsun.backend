<?php

declare(strict_types=1);

namespace Default\Component\Module\Repositories\Contracts;

use Default\Component\Module\Data\ComponentGroup\ChangeStatusComponentGroupData;
use Default\Component\Module\Data\ComponentGroup\CreateComponentGroupData;
use Default\Component\Module\Data\ComponentGroup\UpdateComponentGroupData;
use Default\Component\Module\Entities\ComponentGroup;

interface ComponentGroupRepositoryContract
{
    public function existsById(string $componentGroupId): bool;

    public function existsBySlug(string $slug): bool;

    public function findById(string $componentGroupId): ComponentGroup;

    public function findBySlug(string $slug): ComponentGroup;

    public function load(ComponentGroup $componentGroup, string|array $relationship = []): ComponentGroup;

    public function fresh(ComponentGroup $componentGroup): ComponentGroup;

    public function create(CreateComponentGroupData $data): ComponentGroup;

    public function update(ComponentGroup $componentGroup, UpdateComponentGroupData $data): void;

    public function delete(ComponentGroup $componentGroup): void;

    public function changeStatus(ComponentGroup $componentGroup, ChangeStatusComponentGroupData $data): void;
}
