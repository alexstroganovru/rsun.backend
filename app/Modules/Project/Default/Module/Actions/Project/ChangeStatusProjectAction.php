<?php

declare(strict_types=1);

namespace Project\Default\Module\Actions\Project;

use Project\Default\Module\Data\Project\ChangeStatusProjectData;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Entities\Project;
use Project\Default\Module\Enums\ProjectStatusEnum;
use Project\Default\Module\Exceptions\Entity\Project\ProjectNotChangeStatus;

final class ChangeStatusProjectAction extends AbstractProjectAction
{
    public function __construct(
        public Project $project,
        public ChangeStatusProjectData $data
    ) {
        parent::__construct($project);
    }

    public function handle(): void
    {
        if ($this->project->{ProjectDictionary::FIELD_STATUS} === $this->data->status) {
            return;
        }

        $this->validate();

        match ($this->data->status) {
            ProjectStatusEnum::NEW => throw new ProjectNotChangeStatus('The project cannot change the status to NEW'),
            // TODO: добавить обработку статусов
            default => $this->repository->changeStatus($this->project, $this->data)
        };
    }

    public function validate(): void
    {
        parent::validate();

        match ($this->project->{ProjectDictionary::FIELD_STATUS}) {
            // TODO: добавить обработку статусов
            default => null
        };
    }
}
