<?php

declare(strict_types=1);

namespace Project\Menu\Module\Actions\ProjectMenuElement;

use Project\Default\Module\Entities\Project;
use Project\Menu\Module\Actions\AbstractAction;
use Project\Menu\Module\Data\ProjectMenuElement\CreateProjectMenuElementData;
use Project\Menu\Module\Entities\ProjectMenu;
use Project\Menu\Module\Entities\ProjectMenuElement;

final class CreateProjectMenuElementAction extends AbstractAction
{
    public function __construct(
        public Project $project,
        public ProjectMenu $projectMenu,
        public CreateProjectMenuElementData $data
    ) {
        parent::__construct();
    }

    public function handle(): ProjectMenuElement
    {
        $menuElement = $this->repository->element()->create($this->project, $this->projectMenu, $this->data);
        $this->projectMenu->clearElementListCache();

        return $menuElement;
    }
}
