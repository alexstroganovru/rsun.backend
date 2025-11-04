<?php

declare(strict_types=1);

namespace Media\Image\Module\Actions\Gallery;

use Illuminate\Support\Collection;
use Media\Default\Module\Data\Gallery\GetMediaGalleryData;
use Media\Default\Module\Entities\Contracts\HasMedia;
use Media\Default\Module\Entities\Media;
use Media\Image\Module\Actions\AbstractAction;
use Media\Image\Module\Data\Gallery\GetImageGalleryData;
use Media\Image\Module\Entities\ImageMedia;

class GetImageGalleryAction extends AbstractAction
{
    public function __construct(
        public HasMedia $entity,
        public GetImageGalleryData $data,
    ) {
        parent::__construct($entity);
    }

    /** @return Collection<ImageMedia> */
    public function handle(): Collection
    {
        return $this->service->getMediaGallery(GetMediaGalleryData::from($this->data))
            ->map(static fn (Media $media): ImageMedia => new ImageMedia($media->toArray()));
    }
}
