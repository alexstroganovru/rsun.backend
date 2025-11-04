<?php

declare(strict_types=1);

namespace Shop\Brand\Module\Actions;

use App\Actions\AbstractAction as BaseAction;
use Shop\Brand\Module\Repositories\Contracts\BrandRepositoryContract;
use Shop\Brand\Module\Services\BrandManager;

abstract class AbstractAction extends BaseAction
{
    protected readonly BrandRepositoryContract $repository;

    public function __construct()
    {
        $this->repository = BrandManager::repository();
    }
}
