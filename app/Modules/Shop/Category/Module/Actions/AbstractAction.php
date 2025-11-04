<?php

declare(strict_types=1);

namespace Shop\Category\Module\Actions;

use App\Actions\AbstractAction as BaseAction;
use Shop\Category\Module\Repositories\Contracts\CategoryRepositoryContract;
use Shop\Category\Module\Services\CategoryManager;

abstract class AbstractAction extends BaseAction
{
    protected readonly CategoryRepositoryContract $repository;

    public function __construct()
    {
        $this->repository = CategoryManager::repository();
    }
}
