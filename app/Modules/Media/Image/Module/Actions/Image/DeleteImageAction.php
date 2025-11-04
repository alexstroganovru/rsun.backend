<?php

declare(strict_types=1);

namespace Media\Image\Module\Actions\Image;

use Media\Default\Module\Data\Media\DeleteMediaData;
use Media\Default\Module\Entities\Contracts\HasMedia;
use Media\Image\Module\Actions\AbstractAction;
use Media\Image\Module\Data\Image\DeleteImageData;

class DeleteImageAction extends AbstractAction
{
    public function __construct(
        public HasMedia $entity,
        public DeleteImageData $data,
    ) {
        parent::__construct($entity);
    }

    public function handle(): void
    {
        $this->service->deleteMedia(DeleteMediaData::from([
            'mediaId' => $this->data->imageId,
            ...$this->data->except('imageId')->toArray(),
        ]));
    }
}
