<?php

declare(strict_types=1);

namespace Media\Image\Module\Services;

use Media\Default\Module\Entities\Contracts\HasMedia;
use Media\Image\Module\Services\Contracts\ImageMediaServiceContract;

final class ImageMediaServiceFactory
{
    private HasMedia $entity;

    public function withModel(HasMedia $entity): self
    {
        $this->entity = $entity;

        return $this;
    }

    public function make(): ImageMediaServiceContract
    {
        return new ImageMediaService($this->entity);
        /*
        return app()->make(ImageMediaServiceContract::class, ['entity' => $this->entity]);
        // FIXME: NOT IDEAS WHY NOT WORKING
        */
    }
}
