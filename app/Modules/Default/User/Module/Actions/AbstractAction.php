<?php

declare(strict_types=1);

namespace Default\User\Module\Actions;

use App\Actions\AbstractAction as BaseAction;
use Default\User\Module\Repositories\Contracts\UserRepositoryContract;
use Default\User\Module\Services\UserManager;

abstract class AbstractAction extends BaseAction
{
    protected readonly UserRepositoryContract $repository;

    public function __construct()
    {
        $this->repository = UserManager::repository();
    }
}
