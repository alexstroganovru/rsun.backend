<?php

declare(strict_types=1);

namespace Warehouse\Default\Module\Actions;

use App\Actions\AbstractAction as BaseAction;
use Warehouse\Default\Module\Repositories\Contracts\WarehouseRepositoryContract;
use Warehouse\Default\Module\Services\WarehouseManager;

abstract class AbstractAction extends BaseAction
{
    protected readonly WarehouseRepositoryContract $repository;

    public function __construct()
    {
        $this->repository = WarehouseManager::repository();
    }
}
