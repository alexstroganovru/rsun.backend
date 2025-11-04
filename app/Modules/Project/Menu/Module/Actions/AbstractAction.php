<?php

declare(strict_types=1);

namespace Project\Menu\Module\Actions;

use App\Actions\AbstractAction as BaseAction;
use Project\Menu\Module\Repositories\Contracts\ProjectMenuRepositoryContract;
use Project\Menu\Module\Services\ProjectMenuManager;

abstract class AbstractAction extends BaseAction
{
    protected readonly ProjectMenuRepositoryContract $repository;

    public function __construct()
    {
        $this->repository = ProjectMenuManager::repository();
    }
}
