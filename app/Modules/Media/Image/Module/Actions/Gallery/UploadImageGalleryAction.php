<?php

declare(strict_types=1);

namespace Media\Image\Module\Actions\Gallery;

use Illuminate\Support\Collection;
use Media\Default\Module\Data\Gallery\UploadMediaGalleryData;
use Media\Default\Module\Entities\Contracts\HasMedia;
use Media\Default\Module\Entities\Media;
use Media\Image\Module\Actions\AbstractAction;
use Media\Image\Module\Data\Gallery\UploadImageGalleryData;
use Media\Image\Module\Entities\ImageMedia;

class UploadImageGalleryAction extends AbstractAction
{
    public function __construct(
        public HasMedia $entity,
        public UploadImageGalleryData $data,
    ) {
        parent::__construct($entity);
    }

    public function handle(): Collection
    {
        return $this->service->uploadMediaGallery(UploadMediaGalleryData::from($this->data))
            ->map(static fn (?Media $media) => ($media ? new ImageMedia($media->toArray()) : null));
    }
}
