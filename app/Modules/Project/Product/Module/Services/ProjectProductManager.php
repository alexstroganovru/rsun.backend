<?php

declare(strict_types=1);

namespace Project\Product\Module\Services;

use Project\Default\Module\Entities\Project;
use Project\Default\Module\Repositories\Config\ProjectUrlRepository;
use Project\Product\Module\Actions\AttachProjectProductAction;
use Project\Product\Module\Actions\CreateProjectProductAction;
use Project\Product\Module\Data\ProjectProduct\AttachProjectProductData;
use Project\Product\Module\Data\ProjectProduct\CreateProjectProductData;
use Project\Product\Module\Entities\ProjectProduct;
use Project\Product\Module\Repositories\Contracts\ProjectProductRepositoryContract;
use Project\Product\Module\Repositories\ProjectProductRepository;
use Project\Product\Module\Services\Contracts\ProjectProductServiceContract;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Services\ProductManager;

final class ProjectProductManager
{
    public static function byNew(Project $project, CreateProjectProductData $data): ProjectProductServiceContract
    {
        return self::service($project, (new CreateProjectProductAction($project, $data))->handle());
    }

    public static function byAttach(Project $project, Product $product, AttachProjectProductData $data): ProjectProductServiceContract
    {
        return self::service($project, (new AttachProjectProductAction($project, $product, $data))->handle());
    }

    // ---

    public static function service(Project $project, ProjectProduct $projectProduct): ProjectProductServiceContract
    {
        return self::factory()
            ->withProject($project)
            ->withModel($projectProduct)
            ->make();
    }

    public static function repository(): ProjectProductRepositoryContract
    {
        return new ProjectProductRepository(
            realProduct: ProductManager::repository(),
            url: new ProjectUrlRepository(),
        );
        // return app()->make(ProjectProductRepositoryContract::class); // FIXME: NOT IDEAS WHY NOT WORKING
    }

    // ---

    private static function factory(): ProjectProductServiceFactory
    {
        return new ProjectProductServiceFactory();
    }
}
