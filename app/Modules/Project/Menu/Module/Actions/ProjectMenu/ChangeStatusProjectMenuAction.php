<?php

declare(strict_types=1);

namespace Project\Menu\Module\Actions\ProjectMenu;

use Project\Default\Module\Entities\Project;
use Project\Menu\Module\Data\ProjectMenu\ChangeStatusProjectMenuData;
use Project\Menu\Module\Dictionaries\ProjectMenuDictionary;
use Project\Menu\Module\Entities\ProjectMenu;
use Project\Menu\Module\Enums\ProjectMenuStatusEnum;
use Project\Menu\Module\Exceptions\Entity\ProjectMenu\ProjectMenuNotChangeStatus;

final class ChangeStatusProjectMenuAction extends AbstractProjectMenuAction
{
    public function __construct(
        public Project $project,
        public ProjectMenu $projectMenu,
        public ChangeStatusProjectMenuData $data
    ) {
        parent::__construct($project, $projectMenu);
    }

    public function handle(): void
    {
        if ($this->projectMenu->{ProjectMenuDictionary::FIELD_STATUS} === $this->data->status) {
            return;
        }

        $this->validate();

        match ($this->data->status) {
            ProjectMenuStatusEnum::NEW => throw new ProjectMenuNotChangeStatus('The project menu cannot change the status to NEW'),
            // TODO: добавить обработку статусов
            default => $this->repository->changeStatus($this->project, $this->projectMenu, $this->data)
        };
    }

    public function validate(): void
    {
        parent::validate();

        match ($this->projectMenu->{ProjectMenuDictionary::FIELD_STATUS}) {
            // TODO: добавить обработку статусов
            default => null
        };
    }
}
