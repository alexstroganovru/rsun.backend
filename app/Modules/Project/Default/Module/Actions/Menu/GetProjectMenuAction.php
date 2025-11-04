<?php

declare(strict_types=1);

namespace Project\Default\Module\Actions\Menu;

use Project\Default\Module\Actions\Project\AbstractProjectAction;
use Project\Default\Module\Entities\Project;
use Project\Menu\Module\Data\ProjectMenu\GetProjectMenuData;
use Project\Menu\Module\Entities\ProjectMenu;
use Project\Menu\Module\Exceptions\Entity\ProjectMenu\ProjectMenuNotFound;

final class GetProjectMenuAction extends AbstractProjectAction
{
    public function __construct(
        public Project $project,
        public GetProjectMenuData $data,
    ) {
        parent::__construct($project);
    }

    public function handle(): ProjectMenu
    {
        if ($this->data->menuId !== null) {
            return $this->repository->menu()->findById($this->project, $this->data->menuId);
        }

        if ($this->data->slug !== null) {
            return $this->repository->menu()->findBySlug($this->project, $this->data->slug);
        }

        throw new ProjectMenuNotFound();
    }
}
