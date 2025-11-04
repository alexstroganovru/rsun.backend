<?php

declare(strict_types=1);

namespace Default\Page\Module\Actions;

use App\Actions\AbstractAction as BaseAction;
use Default\Page\Module\Repositories\Contracts\PageRepositoryContract;
use Default\Page\Module\Services\PageManager;

abstract class AbstractAction extends BaseAction
{
    protected readonly PageRepositoryContract $repository;

    public function __construct()
    {
        $this->repository = PageManager::repository();
    }
}
