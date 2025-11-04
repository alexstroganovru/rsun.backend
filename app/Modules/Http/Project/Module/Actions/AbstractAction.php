<?php

declare(strict_types=1);

namespace Http\Project\Module\Actions;

use App\Actions\AbstractAction as BaseAction;
use Http\Project\Module\Repositories\Contracts\ProjectHttpRepositoryContract;
use Http\Project\Module\Services\ProjectHttpManager;

abstract class AbstractAction extends BaseAction
{
    protected readonly ProjectHttpRepositoryContract $repository;

    public function __construct()
    {
        $this->repository = ProjectHttpManager::repository();
    }
}
