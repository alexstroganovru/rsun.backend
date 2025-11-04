<?php

declare(strict_types=1);

namespace Project\Default\Module\Actions\Project;

use Project\Default\Module\Data\Project\UpdateProjectData;
use Project\Default\Module\Entities\Project;

final class UpdateProjectAction extends AbstractProjectAction
{
    public function __construct(
        public Project $project,
        public UpdateProjectData $data
    ) {
        parent::__construct($project);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->update($this->project, $this->data);
    }
}
