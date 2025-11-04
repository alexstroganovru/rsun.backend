<?php

declare(strict_types=1);

namespace Media\Image\Module\Services\Contracts;

use Illuminate\Support\Collection;
use Media\Image\Module\Data\Gallery\ClearImageGalleryData;
use Media\Image\Module\Data\Gallery\GetImageGalleryData;
use Media\Image\Module\Data\Gallery\UploadImageGalleryData;
use Media\Image\Module\Data\Image\DeleteImageData;
use Media\Image\Module\Data\Image\DeleteImageListData;
use Media\Image\Module\Data\Image\GetImageData;
use Media\Image\Module\Data\Image\UpdateImageData;
use Media\Image\Module\Data\Image\UploadImageData;
use Media\Image\Module\Entities\ImageMedia;

interface ImageMediaServiceContract
{
    public function getImage(GetImageData $data): ImageMedia;

    public function uploadImage(UploadImageData $data): ImageMedia;

    public function updateImage(UpdateImageData $data): void;

    public function deleteImage(DeleteImageData $data): void;

    public function deleteImageList(DeleteImageListData $data): void;

    /** @return Collection<ImageMedia> */
    public function getImageGallery(GetImageGalleryData $data): Collection;

    /** @return Collection<ImageMedia> */
    public function uploadImageGallery(UploadImageGalleryData $data): Collection;

    public function clearImageGallery(ClearImageGalleryData $data): self;
}
