<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Actions;

use App\Actions\AbstractAction as BaseAction;
use Shop\Basket\Module\Repositories\Contracts\BasketRepositoryContract;
use Shop\Basket\Module\Services\BasketManager;

abstract class AbstractAction extends BaseAction
{
    protected readonly BasketRepositoryContract $repository;

    public function __construct()
    {
        $this->repository = BasketManager::repository();
    }
}
