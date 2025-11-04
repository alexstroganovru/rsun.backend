<?php

declare(strict_types=1);

namespace Http\Admin\Module\Services\Project;

use Http\Admin\Module\Repositories\Contracts\Project\AdminProjectHttpRepositoryContract;
use Http\Admin\Module\Services\AbstractService;
use Http\Admin\Module\Services\Contracts\Project\AdminProjectHttpServiceContract;

class AdminProjectHttpService extends AbstractService implements AdminProjectHttpServiceContract
{
    public function __construct(
        private readonly AdminProjectHttpRepositoryContract $repository
    ) {}
}
