<?php

declare(strict_types=1);

namespace Media\Image\Module\Actions\Gallery;

use Media\Default\Module\Data\Gallery\ClearMediaGalleryData;
use Media\Default\Module\Entities\Contracts\HasMedia;
use Media\Image\Module\Actions\AbstractAction;
use Media\Image\Module\Data\Gallery\ClearImageGalleryData;

class ClearImageGalleryAction extends AbstractAction
{
    public function __construct(
        public HasMedia $entity,
        public ClearImageGalleryData $data,
    ) {
        parent::__construct($entity);
    }

    public function handle(): void
    {
        $this->service->clearMediaGallery(ClearMediaGalleryData::from($this->data));
    }
}
