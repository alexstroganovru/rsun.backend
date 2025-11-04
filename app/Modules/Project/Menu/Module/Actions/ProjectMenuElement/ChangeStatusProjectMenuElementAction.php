<?php

declare(strict_types=1);

namespace Project\Menu\Module\Actions\ProjectMenuElement;

use Project\Default\Module\Entities\Project;
use Project\Menu\Module\Data\ProjectMenuElement\ChangeStatusProjectMenuElementData;
use Project\Menu\Module\Dictionaries\ProjectMenuElementDictionary;
use Project\Menu\Module\Entities\ProjectMenu;
use Project\Menu\Module\Entities\ProjectMenuElement;
use Project\Menu\Module\Enums\ProjectMenuElementStatusEnum;
use Project\Menu\Module\Exceptions\Entity\ProjectMenuElement\ProjectMenuElementNotChangeStatus;

final class ChangeStatusProjectMenuElementAction extends AbstractProjectMenuElementAction
{
    public function __construct(
        public Project $project,
        public ProjectMenu $projectMenu,
        public ProjectMenuElement $projectMenuElement,
        public ChangeStatusProjectMenuElementData $data
    ) {
        parent::__construct($project, $projectMenu, $projectMenuElement);
    }

    public function handle(): void
    {
        if ($this->projectMenuElement->{ProjectMenuElementDictionary::FIELD_STATUS} === $this->data->status) {
            return;
        }

        $this->validate();

        match ($this->data->status) {
            ProjectMenuElementStatusEnum::NEW => throw new ProjectMenuElementNotChangeStatus('The project menu element cannot change the status to NEW'),
            // TODO: добавить обработку статусов
            default => $this->repository->element()
                ->changeStatus($this->project, $this->projectMenu, $this->projectMenuElement, $this->data)
        };

        $this->projectMenu->clearElementListCache();
    }

    public function validate(): void
    {
        parent::validate();

        match ($this->projectMenuElement->{ProjectMenuElementDictionary::FIELD_STATUS}) {
            // TODO: добавить обработку статусов
            default => null
        };
    }
}
