<?php

declare(strict_types=1);

namespace Project\Default\Module\Actions\Project;

use Project\Default\Module\Actions\AbstractAction;
use Project\Default\Module\Data\Project\CreateProjectData;
use Project\Default\Module\Entities\Project;

final class CreateProjectAction extends AbstractAction
{
    public function __construct(public CreateProjectData $data)
    {
        parent::__construct();
    }

    public function handle(): Project
    {
        return $this->repository->create($this->data);
    }
}
