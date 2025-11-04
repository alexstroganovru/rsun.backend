<?php

declare(strict_types=1);

namespace Project\Menu\Module\Services;

use Project\Default\Module\Entities\Project;
use Project\Menu\Module\Actions\ProjectMenuElement\ChangeStatusProjectMenuElementAction;
use Project\Menu\Module\Actions\ProjectMenuElement\DeleteProjectMenuElementAction;
use Project\Menu\Module\Actions\ProjectMenuElement\UpdateProjectMenuElementAction;
use Project\Menu\Module\Data\ProjectMenuElement\ChangeStatusProjectMenuElementData;
use Project\Menu\Module\Data\ProjectMenuElement\UpdateProjectMenuElementData;
use Project\Menu\Module\Entities\ProjectMenu;
use Project\Menu\Module\Entities\ProjectMenuElement;
use Project\Menu\Module\Exceptions\Entity\ProjectMenu\ProjectMenuNotFoundInProject;
use Project\Menu\Module\Exceptions\Entity\ProjectMenuElement\ProjectMenuElementNotFoundInProject;
use Project\Menu\Module\Repositories\Contracts\ProjectMenuElementRepositoryContract;
use Project\Menu\Module\Services\Contracts\ProjectMenuElementServiceContract;

final class ProjectMenuElementService extends AbstractService implements ProjectMenuElementServiceContract
{
    private ProjectMenuElement $projectMenuElement;

    public function __construct(
        private readonly Project $project,
        private readonly ProjectMenu $projectMenu,
        ProjectMenuElement $projectMenuElement,
        private readonly ProjectMenuElementRepositoryContract $repository,
    ) {
        $this->set($projectMenuElement);
    }

    public function get(): ProjectMenuElement
    {
        return $this->projectMenuElement;
    }

    public function set(ProjectMenuElement $projectMenuElement): self
    {
        $this->projectMenu->getProjectId() !== $this->project->getKey() && throw new ProjectMenuNotFoundInProject();

        $projectMenuElement->getProjectMenuId() !== $this->projectMenu->getKey() &&
        throw new ProjectMenuElementNotFoundInProject();

        $this->projectMenuElement = $this->repository->load($this->project, $this->projectMenu, $projectMenuElement);

        return $this;
    }

    public function refresh(): self
    {
        $this->projectMenuElement = $this->repository->fresh($this->project, $this->projectMenu, $this->projectMenuElement);

        return $this;
    }

    public function update(UpdateProjectMenuElementData $data, bool $refresh = false): self
    {
        (new UpdateProjectMenuElementAction(
            $this->project,
            $this->projectMenu,
            $this->projectMenuElement,
            $data
        ))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    public function delete(): void
    {
        (new DeleteProjectMenuElementAction(
            $this->project,
            $this->projectMenu,
            $this->projectMenuElement
        ))->handle();
    }

    public function changeStatus(ChangeStatusProjectMenuElementData $data, bool $refresh = false): self
    {
        (new ChangeStatusProjectMenuElementAction(
            $this->project,
            $this->projectMenu,
            $this->projectMenuElement,
            $data
        ))->handle();

        return $refresh ? $this->refresh() : $this;
    }
}
