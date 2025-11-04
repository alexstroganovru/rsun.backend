<?php

declare(strict_types=1);

namespace Default\Company\Module\Actions;

use App\Actions\AbstractAction as BaseAction;
use Default\Company\Module\Repositories\Contracts\CompanyRepositoryContract;
use Default\Company\Module\Services\CompanyManager;

abstract class AbstractAction extends BaseAction
{
    protected readonly CompanyRepositoryContract $repository;

    public function __construct()
    {
        $this->repository = CompanyManager::repository();
    }
}
