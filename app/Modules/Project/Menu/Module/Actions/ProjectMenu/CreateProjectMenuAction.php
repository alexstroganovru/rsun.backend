<?php

declare(strict_types=1);

namespace Project\Menu\Module\Actions\ProjectMenu;

use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Entities\Project;
use Project\Default\Module\Enums\ProjectStatusEnum;
use Project\Default\Module\Exceptions\Rule\Project\ProjectDisableChange;
use Project\Menu\Module\Actions\AbstractAction;
use Project\Menu\Module\Data\ProjectMenu\CreateProjectMenuData;
use Project\Menu\Module\Entities\ProjectMenu;

final class CreateProjectMenuAction extends AbstractAction
{
    public function __construct(
        public Project $project,
        public CreateProjectMenuData $data
    ) {
        parent::__construct();
    }

    public function handle(): ProjectMenu
    {
        $this->validate();

        return $this->repository->create($this->project, $this->data);
    }

    private function validate(): void
    {
        ProjectStatusEnum::checkDisableChange($this->project->{ProjectDictionary::FIELD_STATUS}) &&
        throw new ProjectDisableChange();
        // TODO: Добавить это в один класс валидатора повторяется с ProjectAction::validate()
    }
}
