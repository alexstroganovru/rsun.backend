<?php

declare(strict_types=1);

namespace Project\Menu\Module\Services\Contracts;

use Project\Menu\Module\Data\ProjectMenuElement\ChangeStatusProjectMenuElementData;
use Project\Menu\Module\Data\ProjectMenuElement\UpdateProjectMenuElementData;
use Project\Menu\Module\Entities\ProjectMenuElement;

interface ProjectMenuElementServiceContract
{
    public function get(): ProjectMenuElement;

    public function set(ProjectMenuElement $projectMenuElement): self;

    public function refresh(): self;

    public function update(UpdateProjectMenuElementData $data, bool $refresh = false): self;

    public function delete(): void;

    public function changeStatus(ChangeStatusProjectMenuElementData $data, bool $refresh = false): self;
}
