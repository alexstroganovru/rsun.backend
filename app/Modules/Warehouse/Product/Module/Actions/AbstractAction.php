<?php

declare(strict_types=1);

namespace Warehouse\Product\Module\Actions;

use App\Actions\AbstractAction as BaseAction;
use Warehouse\Product\Module\Repositories\Contracts\WarehouseProductRepositoryContract;
use Warehouse\Product\Module\Services\WarehouseProductManager;

abstract class AbstractAction extends BaseAction
{
    protected readonly WarehouseProductRepositoryContract $repository;

    public function __construct()
    {
        $this->repository = WarehouseProductManager::repository();
    }
}
