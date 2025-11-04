<?php

declare(strict_types=1);

namespace Project\Menu\Module\Services\Contracts;

use Project\Menu\Module\Data\ProjectMenu\ChangeStatusProjectMenuData;
use Project\Menu\Module\Data\ProjectMenu\UpdateProjectMenuData;
use Project\Menu\Module\Data\ProjectMenuElement\CreateProjectMenuElementData;
use Project\Menu\Module\Entities\ProjectMenu;
use Project\Menu\Module\Entities\ProjectMenuElement;

interface ProjectMenuServiceContract
{
    public function get(): ProjectMenu;

    public function set(ProjectMenu $projectMenu): self;

    public function refresh(): self;

    public function update(UpdateProjectMenuData $data, bool $refresh = false): self;

    public function delete(): void;

    public function changeStatus(ChangeStatusProjectMenuData $data, bool $refresh = false): self;

    // ---

    public function addElement(CreateProjectMenuElementData $data): ProjectMenuElement;

    public function element(ProjectMenuElement $projectMenuElement): ProjectMenuElementServiceContract;
}
