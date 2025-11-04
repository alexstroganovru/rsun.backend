<?php

declare(strict_types=1);

namespace Project\Default\Module\Actions\Project;

use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Enums\ProjectStatusEnum;
use Project\Default\Module\Exceptions\Rule\Project\ProjectCannotBeDeleted;

final class DeleteProjectAction extends AbstractProjectAction
{
    public function handle(): void
    {
        $this->validate();

        $this->repository->delete($this->project);
    }

    public function validate(): void
    {
        ProjectStatusEnum::checkDisableDelete($this->project->{ProjectDictionary::FIELD_STATUS}) &&
        throw new ProjectCannotBeDeleted();
    }
}
