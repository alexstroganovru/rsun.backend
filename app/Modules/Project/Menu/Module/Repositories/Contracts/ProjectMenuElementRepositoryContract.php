<?php

declare(strict_types=1);

namespace Project\Menu\Module\Repositories\Contracts;

use Project\Default\Module\Entities\Project;
use Project\Menu\Module\Data\ProjectMenuElement\ChangeStatusProjectMenuElementData;
use Project\Menu\Module\Data\ProjectMenuElement\CreateProjectMenuElementData;
use Project\Menu\Module\Data\ProjectMenuElement\UpdateProjectMenuElementData;
use Project\Menu\Module\Entities\ProjectMenu;
use Project\Menu\Module\Entities\ProjectMenuElement;

interface ProjectMenuElementRepositoryContract
{
    public function existsById(
        Project $project,
        ProjectMenu $projectMenu,
        string $projectMenuElementId,
    ): bool;

    public function findById(
        Project $project,
        ProjectMenu $projectMenu,
        string $projectMenuElementId,
    ): ProjectMenuElement;

    public function fresh(
        Project $project,
        ProjectMenu $projectMenu,
        ProjectMenuElement $projectMenuElement,
    ): ProjectMenuElement;

    public function load(
        Project $project,
        ProjectMenu $projectMenu,
        ProjectMenuElement $projectMenuElement,
        string|array $relationship = []
    ): ProjectMenuElement;

    public function create(
        Project $project,
        ProjectMenu $projectMenu,
        CreateProjectMenuElementData $data,
    ): ProjectMenuElement;

    public function update(
        Project $project,
        ProjectMenu $projectMenu,
        ProjectMenuElement $projectMenuElement,
        UpdateProjectMenuElementData $data,
    ): void;

    public function delete(
        Project $project,
        ProjectMenu $projectMenu,
        ProjectMenuElement $projectMenuElement,
    ): void;

    public function changeStatus(
        Project $project,
        ProjectMenu $projectMenu,
        ProjectMenuElement $projectMenuElement,
        ChangeStatusProjectMenuElementData $data,
    ): void;
}
