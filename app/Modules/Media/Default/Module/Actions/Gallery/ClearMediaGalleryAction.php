<?php

declare(strict_types=1);

namespace Media\Default\Module\Actions\Gallery;

use Media\Default\Module\Actions\AbstractAction;
use Media\Default\Module\Data\Gallery\ClearMediaGalleryData;
use Media\Default\Module\Entities\Contracts\HasMedia;

class ClearMediaGalleryAction extends AbstractAction
{
    public function __construct(
        public HasMedia $entity,
        public ClearMediaGalleryData $data,
    ) {
        parent::__construct($entity);
    }

    public function handle(): void
    {
        $this->repository->clearGalleryBySlug($this->entity, $this->data->collection);
    }
}
