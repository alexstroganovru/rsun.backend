<?php

declare(strict_types=1);

namespace Media\Default\Module\Services;

use Media\Default\Module\Entities\Contracts\HasMedia;
use Media\Default\Module\Services\Contracts\MediaServiceContract;

final class MediaServiceFactory
{
    private HasMedia $entity;

    public function withModel(HasMedia $entity): self
    {
        $this->entity = $entity;

        return $this;
    }

    public function make(): MediaServiceContract
    {
        return new MediaService($this->entity);
        /*
        return app()->make(MediaServiceContract::class, ['entity' => $this->entity]);
        // FIXME: NOT IDEAS WHY NOT WORKING
        */
    }
}
