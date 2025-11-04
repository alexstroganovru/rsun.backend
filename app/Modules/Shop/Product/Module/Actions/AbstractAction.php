<?php

declare(strict_types=1);

namespace Shop\Product\Module\Actions;

use App\Actions\AbstractAction as BaseAction;
use Shop\Product\Module\Repositories\Contracts\ProductRepositoryContract;
use Shop\Product\Module\Services\ProductManager;

abstract class AbstractAction extends BaseAction
{
    protected readonly ProductRepositoryContract $repository;

    public function __construct()
    {
        $this->repository = ProductManager::repository();
    }
}
