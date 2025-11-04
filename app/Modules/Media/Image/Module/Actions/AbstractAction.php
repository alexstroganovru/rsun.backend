<?php

declare(strict_types=1);

namespace Media\Image\Module\Actions;

use App\Actions\AbstractAction as BaseAction;
use Media\Default\Module\Entities\Contracts\HasMedia;
use Media\Default\Module\Services\Contracts\MediaServiceContract;
use Media\Default\Module\Services\MediaManager;

abstract class AbstractAction extends BaseAction
{
    protected MediaServiceContract $service;

    public function __construct(public HasMedia $entity)
    {
        $this->service = MediaManager::service($this->entity);
    }
}
