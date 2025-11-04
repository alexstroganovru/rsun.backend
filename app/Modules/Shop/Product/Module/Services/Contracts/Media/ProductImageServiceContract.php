<?php

declare(strict_types=1);

namespace Shop\Product\Module\Services\Contracts\Media;

use Illuminate\Support\Collection;
use Media\Image\Module\Entities\ImageMedia;
use Shop\Product\Module\Data\Product\Media\Images\UploadDefaultImageGalleryData;
use Shop\Product\Module\Data\Product\Media\Images\UploadPreviewImageData;

interface ProductImageServiceContract
{
    public function getPreviewImage(): ImageMedia;

    public function uploadPreviewImage(UploadPreviewImageData $data): ImageMedia;

    public function deletePreviewImage(): void;

    public function getDefaultGallery(): Collection;

    public function uploadToDefaultGallery(UploadDefaultImageGalleryData $data): Collection;

    public function clearDefaultGallery(): void;
}
