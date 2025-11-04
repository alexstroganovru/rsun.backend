<?php

declare(strict_types=1);

namespace Http\Admin\Module\Services\Crm;

use Http\Admin\Module\Repositories\Contracts\Crm\AdminCrmHttpRepositoryContract;
use Http\Admin\Module\Services\AbstractService;
use Http\Admin\Module\Services\Contracts\Crm\AdminCrmHttpServiceContract;

class AdminCrmHttpService extends AbstractService implements AdminCrmHttpServiceContract
{
    public function __construct(
        private readonly AdminCrmHttpRepositoryContract $repository
    ) {}
}
