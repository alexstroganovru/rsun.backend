<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions;

use App\Actions\AbstractAction as BaseAction;
use Shop\Order\Module\Repositories\Contracts\OrderRepositoryContract;
use Shop\Order\Module\Services\OrderManager;

abstract class AbstractAction extends BaseAction
{
    protected readonly OrderRepositoryContract $repository;

    public function __construct()
    {
        $this->repository = OrderManager::repository();
    }
}
