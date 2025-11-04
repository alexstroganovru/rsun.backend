<?php

declare(strict_types=1);

namespace Project\Menu\Module\Services;

use Project\Default\Module\Entities\Project;
use Project\Menu\Module\Actions\ProjectMenu\CreateProjectMenuAction;
use Project\Menu\Module\Data\ProjectMenu\CreateProjectMenuData;
use Project\Menu\Module\Entities\ProjectMenu;
use Project\Menu\Module\Repositories\Contracts\ProjectMenuRepositoryContract;
use Project\Menu\Module\Repositories\ProjectMenuElementRepository;
use Project\Menu\Module\Repositories\ProjectMenuRepository;
use Project\Menu\Module\Services\Contracts\ProjectMenuServiceContract;

final class ProjectMenuManager
{
    public static function byNew(Project $project, CreateProjectMenuData $data): ProjectMenuServiceContract
    {
        return self::service($project, (new CreateProjectMenuAction($project, $data))->handle());
    }

    // ---

    public static function service(Project $project, ProjectMenu $projectMenu): ProjectMenuServiceContract
    {
        return self::factory()
            ->withProject($project)
            ->withModel($projectMenu)
            ->make();
    }

    public static function repository(): ProjectMenuRepositoryContract
    {
        return new ProjectMenuRepository(
            element: new ProjectMenuElementRepository(),
        );
        // return app()->make(ProjectMenuRepositoryContract::class); // FIXME: NOT IDEAS WHY NOT WORKING
    }

    // ---

    private static function factory(): ProjectMenuServiceFactory
    {
        return new ProjectMenuServiceFactory();
    }
}
