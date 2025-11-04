<?php

declare(strict_types=1);

namespace Default\Component\Module\Repositories\Contracts;

use Default\Component\Module\Data\Component\ChangeStatusComponentData;
use Default\Component\Module\Data\Component\CreateComponentData;
use Default\Component\Module\Data\Component\UpdateComponentData;
use Default\Component\Module\Entities\Component;

interface ComponentRepositoryContract
{
    public function group(): ComponentGroupRepositoryContract;

    // ---

    public function existsById(string $componentId): bool;

    public function existsBySlug(string $slug): bool;

    public function findById(string $componentId): Component;

    public function findBySlug(string $slug): Component;

    public function load(Component $component, string|array $relationship = []): Component;

    public function fresh(Component $component): Component;

    public function create(CreateComponentData $data): Component;

    public function update(Component $component, UpdateComponentData $data): void;

    public function delete(Component $component): void;

    public function changeStatus(Component $component, ChangeStatusComponentData $data): void;
}
