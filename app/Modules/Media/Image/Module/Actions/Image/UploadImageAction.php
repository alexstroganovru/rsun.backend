<?php

declare(strict_types=1);

namespace Media\Image\Module\Actions\Image;

use Media\Default\Module\Actions\Media\UploadMediaAction;
use Media\Default\Module\Data\Media\UploadMediaData;
use Media\Default\Module\Entities\Contracts\HasMedia;
use Media\Default\Module\Exceptions\Rule\FileMimeTypeNotAllowed;
use Media\Image\Module\Actions\AbstractAction;
use Media\Image\Module\Data\Image\UploadImageData;
use Media\Image\Module\Entities\ImageMedia;
use Media\Image\Module\Exceptions\ImageMimeTypeNotAllowed;

class UploadImageAction extends AbstractAction
{
    public function __construct(
        public HasMedia $entity,
        public UploadImageData $data,
    ) {
        parent::__construct($entity);
    }

    public function handle(): ImageMedia
    {
        try {
            $media = (new UploadMediaAction($this->entity, UploadMediaData::from($this->data)))->handle();

            return new ImageMedia($media->toArray());
        } catch (FileMimeTypeNotAllowed $e) {
            throw new ImageMimeTypeNotAllowed($e->getMessage(), previous: $e);
        }
    }
}
