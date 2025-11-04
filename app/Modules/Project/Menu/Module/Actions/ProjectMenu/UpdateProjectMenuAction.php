<?php

declare(strict_types=1);

namespace Project\Menu\Module\Actions\ProjectMenu;

use Project\Default\Module\Entities\Project;
use Project\Menu\Module\Data\ProjectMenu\UpdateProjectMenuData;
use Project\Menu\Module\Entities\ProjectMenu;

final class UpdateProjectMenuAction extends AbstractProjectMenuAction
{
    public function __construct(
        public Project $project,
        public ProjectMenu $projectMenu,
        public UpdateProjectMenuData $data
    ) {
        parent::__construct($project, $projectMenu);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->update($this->project, $this->projectMenu, $this->data);
    }
}
