<?php

declare(strict_types=1);

namespace Shop\Product\Module\Services\Media;

use Illuminate\Support\Collection;
use Media\Default\Module\MediaProvider;
use Media\Image\Module\Data\Gallery\ClearImageGalleryData;
use Media\Image\Module\Data\Gallery\GetImageGalleryData;
use Media\Image\Module\Data\Gallery\UploadImageGalleryData;
use Media\Image\Module\Data\Image\DeleteImageData;
use Media\Image\Module\Data\Image\GetImageData;
use Media\Image\Module\Data\Image\UploadImageData;
use Media\Image\Module\Entities\ImageMedia;
use Media\Image\Module\Services\Contracts\ImageMediaServiceContract;
use Shop\Product\Module\Data\Product\Media\Images\UploadDefaultImageGalleryData;
use Shop\Product\Module\Data\Product\Media\Images\UploadPreviewImageData;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Services\AbstractService;
use Shop\Product\Module\Services\Contracts\Media\ProductImageServiceContract;

final class ProductImageService extends AbstractService implements ProductImageServiceContract
{
    private ImageMediaServiceContract $service;

    public function __construct(
        private readonly Product $product,
    ) {
        $this->service = MediaProvider::image($this->product);
    }

    public function getPreviewImage(): ImageMedia
    {
        return $this->service->getImage(GetImageData::from([
            'collection' => ProductDictionary::MEDIA_IMAGE_PREVIEW_COLLECTION,
        ]));
    }

    public function uploadPreviewImage(UploadPreviewImageData $data): ImageMedia
    {
        return $this->service->uploadImage(UploadImageData::from([
            'collection' => ProductDictionary::MEDIA_IMAGE_PREVIEW_COLLECTION,
            ...$data->toArray(),
            'disk' => ProductDictionary::MEDIA_IMAGE_PREVIEW_DEFAULT_DISK,
            'mimeTypes' => ProductDictionary::MEDIA_IMAGE_PREVIEW_MIME_TYPES,
        ]));
    }

    public function deletePreviewImage(): void
    {
        $this->service->deleteImage(DeleteImageData::from([
            'collection' => ProductDictionary::MEDIA_IMAGE_PREVIEW_COLLECTION,
        ]));
    }

    // ---

    public function getDefaultGallery(): Collection
    {
        return $this->service->getImageGallery(GetImageGalleryData::from([
            'collection' => ProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_COLLECTION,
        ]));
    }

    public function uploadToDefaultGallery(UploadDefaultImageGalleryData $data): Collection
    {
        return $this->service->uploadImageGallery(UploadImageGalleryData::from([
            'collection' => ProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_COLLECTION,
            ...$data->toArray(),
            'disk' => ProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_DISK,
            'mimeTypes' => ProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_MIME_TYPES,
        ]));
    }

    public function clearDefaultGallery(): void
    {
        $this->service->clearImageGallery(ClearImageGalleryData::from([
            'collection' => ProductDictionary::MEDIA_IMAGE_GALLERY_DEFAULT_COLLECTION,
        ]));
    }
}
