<?php

declare(strict_types=1);

namespace Media\Image\Module\Services;

use Illuminate\Support\Collection;
use Media\Default\Module\Entities\Contracts\HasMedia;
use Media\Image\Module\Actions\Gallery\ClearImageGalleryAction;
use Media\Image\Module\Actions\Gallery\GetImageGalleryAction;
use Media\Image\Module\Actions\Gallery\UploadImageGalleryAction;
use Media\Image\Module\Actions\Image\DeleteImageAction;
use Media\Image\Module\Actions\Image\DeleteImageListAction;
use Media\Image\Module\Actions\Image\GetImageAction;
use Media\Image\Module\Actions\Image\UpdateImageAction;
use Media\Image\Module\Actions\Image\UploadImageAction;
use Media\Image\Module\Data\Gallery\ClearImageGalleryData;
use Media\Image\Module\Data\Gallery\GetImageGalleryData;
use Media\Image\Module\Data\Gallery\UploadImageGalleryData;
use Media\Image\Module\Data\Image\DeleteImageData;
use Media\Image\Module\Data\Image\DeleteImageListData;
use Media\Image\Module\Data\Image\GetImageData;
use Media\Image\Module\Data\Image\UpdateImageData;
use Media\Image\Module\Data\Image\UploadImageData;
use Media\Image\Module\Entities\ImageMedia;
use Media\Image\Module\Services\Contracts\ImageMediaServiceContract;

final class ImageMediaService extends AbstractService implements ImageMediaServiceContract
{
    public function __construct(private readonly HasMedia $entity) {}

    public function getImage(GetImageData $data): ImageMedia
    {
        return (new GetImageAction($this->entity, $data))->handle();
    }

    public function uploadImage(UploadImageData $data): ImageMedia
    {
        return (new UploadImageAction($this->entity, $data))->handle();
    }

    public function updateImage(UpdateImageData $data): void
    {
        (new UpdateImageAction($this->entity, $data))->handle();
    }

    public function deleteImage(DeleteImageData $data): void
    {
        (new DeleteImageAction($this->entity, $data))->handle();
    }

    public function deleteImageList(DeleteImageListData $data): void
    {
        (new DeleteImageListAction($this->entity, $data))->handle();
    }

    /** @return Collection<ImageMedia> */
    public function getImageGallery(GetImageGalleryData $data): Collection
    {
        return (new GetImageGalleryAction($this->entity, $data))->handle();
    }

    /** @return Collection<ImageMedia> */
    public function uploadImageGallery(UploadImageGalleryData $data): Collection
    {
        return (new UploadImageGalleryAction($this->entity, $data))->handle();
    }

    public function clearImageGallery(ClearImageGalleryData $data): self
    {
        (new ClearImageGalleryAction($this->entity, $data))->handle();

        return $this;
    }
}
