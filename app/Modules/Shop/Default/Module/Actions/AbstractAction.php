<?php

declare(strict_types=1);

namespace Shop\Default\Module\Actions;

use App\Actions\AbstractAction as BaseAction;
use Shop\Default\Module\Repositories\Contracts\ShopRepositoryContract;
use Shop\Default\Module\Services\ShopManager;

abstract class AbstractAction extends BaseAction
{
    protected readonly ShopRepositoryContract $repository;

    public function __construct()
    {
        $this->repository = ShopManager::repository();
    }
}
