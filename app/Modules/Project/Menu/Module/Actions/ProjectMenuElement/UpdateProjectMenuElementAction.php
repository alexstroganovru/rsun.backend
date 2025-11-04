<?php

declare(strict_types=1);

namespace Project\Menu\Module\Actions\ProjectMenuElement;

use Project\Default\Module\Entities\Project;
use Project\Menu\Module\Data\ProjectMenuElement\UpdateProjectMenuElementData;
use Project\Menu\Module\Entities\ProjectMenu;
use Project\Menu\Module\Entities\ProjectMenuElement;

final class UpdateProjectMenuElementAction extends AbstractProjectMenuElementAction
{
    public function __construct(
        public Project $project,
        public ProjectMenu $projectMenu,
        public ProjectMenuElement $projectMenuElement,
        public UpdateProjectMenuElementData $data
    ) {
        parent::__construct($project, $projectMenu, $projectMenuElement);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->element()
            ->update($this->project, $this->projectMenu, $this->projectMenuElement, $this->data);

        $this->projectMenu->clearElementListCache();
    }
}
