<?php

declare(strict_types=1);

namespace Project\Menu\Module\Services;

use Project\Default\Module\Entities\Project;
use Project\Menu\Module\Entities\ProjectMenu;
use Project\Menu\Module\Services\Contracts\ProjectMenuServiceContract;

final class ProjectMenuServiceFactory
{
    private Project $project;

    private ProjectMenu $projectMenu;

    public function withProject(Project $project): self
    {
        $this->project = $project;

        return $this;
    }

    public function withModel(ProjectMenu $projectMenu): self
    {
        $this->projectMenu = $projectMenu;

        return $this;
    }

    public function make(): ProjectMenuServiceContract
    {
        return new ProjectMenuService($this->project, $this->projectMenu, ProjectMenuManager::repository());
        /*
        return app()->make(ProjectMenuServiceContract::class, [
            'project' => $this->project,
            'projectMenu' => $this->projectMenu,
            'repository' => ProjectMenuManager::repository(),
        ]);
        // FIXME: NOT IDEAS WHY NOT WORKING
        */
    }
}
