<?php

declare(strict_types=1);

namespace Http\Project\Module\Services;

use Http\Project\Module\Services\Contracts\ProjectHttpServiceContract;
use Project\Default\Module\Entities\Project;

final class ProjectHttpServiceFactory
{
    private Project $project;

    public function withModel(Project $project): self
    {
        $this->project = $project;

        return $this;
    }

    public function make(): ProjectHttpServiceContract
    {
        return new ProjectHttpService($this->project, ProjectHttpManager::repository());
        /*
        return app()->make(ProjectHttpServiceContract::class, [
            'project' => $this->project,
            'repository' => ProjectHttpManager::repository(),
        ]);
        // FIXME: NOT IDEAS WHY NOT WORKING
        */
    }
}
