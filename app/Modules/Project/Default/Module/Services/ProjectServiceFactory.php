<?php

declare(strict_types=1);

namespace Project\Default\Module\Services;

use Project\Default\Module\Entities\Project;
use Project\Default\Module\Services\Contracts\ProjectServiceContract;

final class ProjectServiceFactory
{
    private Project $project;

    public function withModel(Project $project): self
    {
        $this->project = $project;

        return $this;
    }

    public function make(): ProjectServiceContract
    {
        return new ProjectService($this->project, ProjectManager::repository());
        /*
        return app()->make(ProjectServiceContract::class, [
            'project' => $this->project,
            'repository' => ProjectManager::repository(),
        ]);
        // FIXME: NOT IDEAS WHY NOT WORKING
        */
    }
}
