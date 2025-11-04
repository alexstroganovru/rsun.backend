<?php

declare(strict_types=1);

namespace Media\Image\Module\Actions\Image;

use Media\Default\Module\Data\Media\UpdateMediaData;
use Media\Default\Module\Entities\Contracts\HasMedia;
use Media\Image\Module\Actions\AbstractAction;
use Media\Image\Module\Data\Image\UpdateImageData;

class UpdateImageAction extends AbstractAction
{
    public function __construct(
        public HasMedia $entity,
        public UpdateImageData $data,
    ) {
        parent::__construct($entity);
    }

    public function handle(): void
    {
        $this->service->updateMedia(UpdateMediaData::from($this->data));
    }
}
