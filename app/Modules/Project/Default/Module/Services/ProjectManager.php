<?php

declare(strict_types=1);

namespace Project\Default\Module\Services;

use Default\Page\Module\Repositories\PageComponentRepository;
use Default\Page\Module\Repositories\PageRepository;
use Project\Default\Module\Actions\Project\CreateProjectAction;
use Project\Default\Module\Data\Project\CreateProjectData;
use Project\Default\Module\Entities\Project;
use Project\Default\Module\Repositories\Config\ProjectUrlRepository;
use Project\Default\Module\Repositories\Contracts\ProjectRepositoryContract;
use Project\Default\Module\Repositories\ProjectBasketRepository;
use Project\Default\Module\Repositories\ProjectOrderRepository;
use Project\Default\Module\Repositories\ProjectPageRepository;
use Project\Default\Module\Repositories\ProjectRepository;
use Project\Default\Module\Services\Contracts\ProjectServiceContract;
use Project\Menu\Module\Services\ProjectMenuManager;
use Project\Product\Module\Services\ProjectProductManager;

final class ProjectManager
{
    public static function byNew(CreateProjectData $data): ProjectServiceContract
    {
        return self::service((new CreateProjectAction($data))->handle());
    }

    // ---

    public static function service(Project $project): ProjectServiceContract
    {
        return self::factory()
            ->withModel($project)
            ->make();
    }

    public static function repository(): ProjectRepositoryContract
    {
        return new ProjectRepository(
            menu: ProjectMenuManager::repository(),

            page: new ProjectPageRepository(
                realPage: new PageRepository(
                    component: new PageComponentRepository()
                ),
                url: new ProjectUrlRepository(),
            ),
            product: ProjectProductManager::repository(),

            basket: new ProjectBasketRepository(),

            order: new ProjectOrderRepository(),
        );
        // return app()->make(ProjectRepositoryContract::class); // FIXME: NOT IDEAS WHY NOT WORKING
    }

    // ---

    private static function factory(): ProjectServiceFactory
    {
        return new ProjectServiceFactory();
    }
}
