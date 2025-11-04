<?php

declare(strict_types=1);

namespace Default\Component\Module\Actions;

use App\Actions\AbstractAction as BaseAction;
use Default\Component\Module\Repositories\Contracts\ComponentRepositoryContract;
use Default\Component\Module\Services\ComponentManager;

abstract class AbstractAction extends BaseAction
{
    protected readonly ComponentRepositoryContract $repository;

    public function __construct()
    {
        $this->repository = ComponentManager::repository();
    }
}
