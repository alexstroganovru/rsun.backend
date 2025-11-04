<?php

declare(strict_types=1);

namespace Project\Menu\Module\Services;

use Project\Default\Module\Entities\Project;
use Project\Menu\Module\Actions\ProjectMenu\ChangeStatusProjectMenuAction;
use Project\Menu\Module\Actions\ProjectMenu\DeleteProjectMenuAction;
use Project\Menu\Module\Actions\ProjectMenu\UpdateProjectMenuAction;
use Project\Menu\Module\Actions\ProjectMenuElement\CreateProjectMenuElementAction;
use Project\Menu\Module\Data\ProjectMenu\ChangeStatusProjectMenuData;
use Project\Menu\Module\Data\ProjectMenu\UpdateProjectMenuData;
use Project\Menu\Module\Data\ProjectMenuElement\CreateProjectMenuElementData;
use Project\Menu\Module\Entities\ProjectMenu;
use Project\Menu\Module\Entities\ProjectMenuElement;
use Project\Menu\Module\Exceptions\Entity\ProjectMenu\ProjectMenuNotFoundInProject;
use Project\Menu\Module\Repositories\Contracts\ProjectMenuRepositoryContract;
use Project\Menu\Module\Services\Contracts\ProjectMenuElementServiceContract;
use Project\Menu\Module\Services\Contracts\ProjectMenuServiceContract;

final class ProjectMenuService extends AbstractService implements ProjectMenuServiceContract
{
    private ProjectMenu $projectMenu;

    public function __construct(
        private readonly Project $project,
        ProjectMenu $projectMenu,
        private readonly ProjectMenuRepositoryContract $repository,
    ) {
        $this->set($projectMenu);
    }

    public function get(): ProjectMenu
    {
        return $this->projectMenu;
    }

    public function set(ProjectMenu $projectMenu): self
    {
        $projectMenu->getProjectId() !== $this->project->getKey() && throw new ProjectMenuNotFoundInProject();

        $this->projectMenu = $this->repository->load($this->project, $projectMenu);

        return $this;
    }

    public function refresh(): self
    {
        $this->projectMenu = $this->repository->fresh($this->project, $this->projectMenu);

        return $this;
    }

    public function update(UpdateProjectMenuData $data, bool $refresh = false): self
    {
        (new UpdateProjectMenuAction($this->project, $this->projectMenu, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    public function delete(): void
    {
        (new DeleteProjectMenuAction($this->project, $this->projectMenu))->handle();
    }

    public function changeStatus(ChangeStatusProjectMenuData $data, bool $refresh = false): self
    {
        (new ChangeStatusProjectMenuAction($this->project, $this->projectMenu, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    // ---

    public function addElement(CreateProjectMenuElementData $data): ProjectMenuElement
    {
        return (new CreateProjectMenuElementAction($this->project, $this->projectMenu, $data))->handle();
    }

    public function element(ProjectMenuElement $projectMenuElement): ProjectMenuElementServiceContract
    {
        return new ProjectMenuElementService(
            $this->project,
            $this->projectMenu,
            $projectMenuElement,
            $this->repository->element()
        );
    }
}
