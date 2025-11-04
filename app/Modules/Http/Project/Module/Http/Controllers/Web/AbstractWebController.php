<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Controllers\Web;

use App\Http\Controllers\Web\AbstractWebController as BaseController;
use Http\Project\Module\Services\Contracts\ProjectHttpServiceContract;
use Http\Project\Module\Services\ProjectHttpManager;
use OpenApi\Annotations as OA;
use Project\Default\Module\Entities\Project;
use Spatie\Multitenancy\Models\Tenant;

/**
 * @OA\Server(url="http://shop.rsun.local", description="shop server")
 * @OA\Server(url="http://wholesale.rsun.local", description="wholesale server")
 */
abstract class AbstractWebController extends BaseController
{
    public readonly ProjectHttpServiceContract $service;

    public function __construct()
    {
        /** @var Project $project */
        $project = Tenant::current();

        $this->service = ProjectHttpManager::service($project);
    }
}
