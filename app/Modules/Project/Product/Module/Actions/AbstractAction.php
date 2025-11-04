<?php

declare(strict_types=1);

namespace Project\Product\Module\Actions;

use App\Actions\AbstractAction as BaseAction;
use Project\Product\Module\Repositories\Contracts\ProjectProductRepositoryContract;
use Project\Product\Module\Services\ProjectProductManager;

abstract class AbstractAction extends BaseAction
{
    protected readonly ProjectProductRepositoryContract $repository;

    public function __construct()
    {
        $this->repository = ProjectProductManager::repository();
    }
}
