<?php

declare(strict_types=1);

namespace Media\Image\Module\Actions\Image;

use Media\Default\Module\Data\Media\GetMediaData;
use Media\Default\Module\Entities\Contracts\HasMedia;
use Media\Image\Module\Actions\AbstractAction;
use Media\Image\Module\Data\Image\GetImageData;
use Media\Image\Module\Entities\ImageMedia;

class GetImageAction extends AbstractAction
{
    public function __construct(
        public HasMedia $entity,
        public GetImageData $data,
    ) {
        parent::__construct($entity);
    }

    public function handle(): ImageMedia
    {
        $media = $this->service->getMedia(GetMediaData::from([
            'mediaId' => $this->data->imageId,
            ...$this->data->except('imageId')->toArray(),
        ]));

        return new ImageMedia($media->toArray());
    }
}
