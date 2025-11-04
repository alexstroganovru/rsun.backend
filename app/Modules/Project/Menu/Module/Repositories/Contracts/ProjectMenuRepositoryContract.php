<?php

declare(strict_types=1);

namespace Project\Menu\Module\Repositories\Contracts;

use Project\Default\Module\Entities\Project;
use Project\Menu\Module\Data\ProjectMenu\ChangeStatusProjectMenuData;
use Project\Menu\Module\Data\ProjectMenu\CreateProjectMenuData;
use Project\Menu\Module\Data\ProjectMenu\UpdateProjectMenuData;
use Project\Menu\Module\Entities\ProjectMenu;

interface ProjectMenuRepositoryContract
{
    public function element(): ProjectMenuElementRepositoryContract;

    // ---

    public function existsById(Project $project, string $projectMenuId): bool;

    public function existsBySlug(Project $project, string $slug): bool;

    public function findById(Project $project, string $projectMenuId): ProjectMenu;

    public function findBySlug(Project $project, string $slug): ProjectMenu;

    public function fresh(Project $project, ProjectMenu $projectMenu): ProjectMenu;

    public function load(Project $project, ProjectMenu $projectMenu, string|array $relationship = []): ProjectMenu;

    public function create(Project $project, CreateProjectMenuData $data): ProjectMenu;

    public function update(Project $project, ProjectMenu $projectMenu, UpdateProjectMenuData $data): void;

    public function delete(Project $project, ProjectMenu $projectMenu): void;

    public function changeStatus(
        Project $project,
        ProjectMenu $projectMenu,
        ChangeStatusProjectMenuData $data
    ): void;
}
