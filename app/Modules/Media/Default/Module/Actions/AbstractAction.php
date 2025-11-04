<?php

declare(strict_types=1);

namespace Media\Default\Module\Actions;

use App\Actions\AbstractAction as BaseAction;
use Media\Default\Module\Entities\Contracts\HasMedia;
use Media\Default\Module\Repositories\Contracts\MediaRepositoryContract;
use Media\Default\Module\Services\MediaManager;

abstract class AbstractAction extends BaseAction
{
    protected readonly MediaRepositoryContract $repository;

    public function __construct(public HasMedia $entity)
    {
        $this->repository = MediaManager::repository();
    }
}
