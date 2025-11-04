<?php

declare(strict_types=1);

namespace Project\Menu\Module\Actions\ProjectMenu;

use Project\Default\Module\Entities\Project;
use Project\Menu\Module\Actions\AbstractAction;
use Project\Menu\Module\Entities\ProjectMenu;

abstract class AbstractProjectMenuAction extends AbstractAction
{
    public function __construct(
        public Project $project,
        public ProjectMenu $projectMenu,
    ) {
        parent::__construct($project);
    }

    public function validate(): void {}
}
