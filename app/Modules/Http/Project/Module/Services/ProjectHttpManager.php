<?php

declare(strict_types=1);

namespace Http\Project\Module\Services;

use Http\Project\Module\Repositories\Contracts\ProjectHttpRepositoryContract;
use Http\Project\Module\Repositories\ProjectByPageHttpRepository;
use Http\Project\Module\Repositories\ProjectByProductHttpRepository;
use Http\Project\Module\Repositories\ProjectHttpRepository;
use Http\Project\Module\Services\Contracts\ProjectHttpServiceContract;
use Project\Default\Module\Entities\Project;

final class ProjectHttpManager
{
    public static function service(Project $project): ProjectHttpServiceContract
    {
        return self::factory()
            ->withModel($project)
            ->make();
    }

    public static function repository(): ProjectHttpRepositoryContract
    {
        return new ProjectHttpRepository(
            byPage: new ProjectByPageHttpRepository(),
            byProduct: new ProjectByProductHttpRepository(),
        );
        // return app()->make(ProjectHttpRepositoryContract::class); // FIXME: NOT IDEAS WHY NOT WORKING
    }

    // ---

    private static function factory(): ProjectHttpServiceFactory
    {
        return new ProjectHttpServiceFactory();
    }
}
