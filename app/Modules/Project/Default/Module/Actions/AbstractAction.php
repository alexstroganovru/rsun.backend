<?php

declare(strict_types=1);

namespace Project\Default\Module\Actions;

use App\Actions\AbstractAction as BaseAction;
use Project\Default\Module\Repositories\Contracts\ProjectRepositoryContract;
use Project\Default\Module\Services\ProjectManager;

abstract class AbstractAction extends BaseAction
{
    protected readonly ProjectRepositoryContract $repository;

    public function __construct()
    {
        $this->repository = ProjectManager::repository();
    }
}
