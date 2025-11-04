<?php

declare(strict_types=1);

namespace Project\Menu\Module\Actions\ProjectMenuElement;

use Project\Default\Module\Entities\Project;
use Project\Menu\Module\Actions\ProjectMenu\AbstractProjectMenuAction;
use Project\Menu\Module\Entities\ProjectMenu;
use Project\Menu\Module\Entities\ProjectMenuElement;

abstract class AbstractProjectMenuElementAction extends AbstractProjectMenuAction
{
    public function __construct(
        public Project $project,
        public ProjectMenu $projectMenu,
        public ProjectMenuElement $projectMenuElement,
    ) {
        parent::__construct($project, $projectMenu);
    }
}
