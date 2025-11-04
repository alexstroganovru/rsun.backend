<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Controllers\Api;

use App\Http\Controllers\Api\AbstractApiController as BaseController;
use Http\Project\Module\Services\Contracts\ProjectHttpServiceContract;
use Http\Project\Module\Services\ProjectHttpManager;
use OpenApi\Annotations as OA;
use Project\Default\Module\Entities\Project;
use Spatie\Multitenancy\Models\Tenant;

/**
 * @OA\Server(url="http://shop.rsun.local/api/v1", description="shop server")
 * @OA\Server(url="http://wholesale.rsun.local/api/v1", description="wholesale server")
 */
abstract class AbstractApiController extends BaseController
{
    public readonly ProjectHttpServiceContract $service;

    public function __construct()
    {
        /** @var Project $project */
        $project = Tenant::current();

        $this->service = ProjectHttpManager::service($project);
    }
}
