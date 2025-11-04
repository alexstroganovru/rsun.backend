<?php

declare(strict_types=1);

namespace Project\Product\Module\Services;

use Project\Default\Module\Entities\Project;
use Project\Product\Module\Entities\ProjectProduct;
use Project\Product\Module\Services\Contracts\ProjectProductServiceContract;

final class ProjectProductServiceFactory
{
    private Project $project;

    private ProjectProduct $projectProduct;

    public function withProject(Project $project): self
    {
        $this->project = $project;

        return $this;
    }

    public function withModel(ProjectProduct $projectProduct): self
    {
        $this->projectProduct = $projectProduct;

        return $this;
    }

    public function make(): ProjectProductServiceContract
    {
        return new ProjectProductService($this->project, $this->projectProduct, ProjectProductManager::repository());
        /*
        return app()->make(ProjectProductServiceContract::class, [
            'project' => $this->project,
            'projectProduct' => $this->projectProduct,
            'repository' => ProjectProductManager::repository(),
        ]);
        // FIXME: NOT IDEAS WHY NOT WORKING
        */
    }
}
