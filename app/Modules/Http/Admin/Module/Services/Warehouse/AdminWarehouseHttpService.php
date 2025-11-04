<?php

declare(strict_types=1);

namespace Http\Admin\Module\Services\Warehouse;

use Http\Admin\Module\Repositories\Contracts\Warehouse\AdminWarehouseHttpRepositoryContract;
use Http\Admin\Module\Services\AbstractService;
use Http\Admin\Module\Services\Contracts\Warehouse\AdminWarehouseHttpServiceContract;

class AdminWarehouseHttpService extends AbstractService implements AdminWarehouseHttpServiceContract
{
    public function __construct(
        private readonly AdminWarehouseHttpRepositoryContract $repository
    ) {}
}
