<?php

declare(strict_types=1);

namespace Media\Default\Module\Services;

use Illuminate\Support\Collection;
use Media\Default\Module\Actions\Gallery\ClearMediaGalleryAction;
use Media\Default\Module\Actions\Gallery\GetMediaGalleryAction;
use Media\Default\Module\Actions\Gallery\UploadMediaGalleryAction;
use Media\Default\Module\Actions\Media\DeleteMediaAction;
use Media\Default\Module\Actions\Media\DeleteMediaListAction;
use Media\Default\Module\Actions\Media\GetMediaAction;
use Media\Default\Module\Actions\Media\UpdateMediaAction;
use Media\Default\Module\Actions\Media\UploadMediaAction;
use Media\Default\Module\Data\Gallery\ClearMediaGalleryData;
use Media\Default\Module\Data\Gallery\GetMediaGalleryData;
use Media\Default\Module\Data\Gallery\UploadMediaGalleryData;
use Media\Default\Module\Data\Media\DeleteMediaData;
use Media\Default\Module\Data\Media\DeleteMediaListData;
use Media\Default\Module\Data\Media\GetMediaData;
use Media\Default\Module\Data\Media\UpdateMediaData;
use Media\Default\Module\Data\Media\UploadMediaData;
use Media\Default\Module\Entities\Contracts\HasMedia;
use Media\Default\Module\Entities\Media;
use Media\Default\Module\Services\Contracts\MediaServiceContract;
use Media\Image\Module\Services\AbstractService;

final class MediaService extends AbstractService implements MediaServiceContract
{
    public function __construct(
        private readonly HasMedia $entity,
    ) {}

    public function getMedia(GetMediaData $data): Media
    {
        return (new GetMediaAction($this->entity, $data))->handle();
    }

    public function uploadMedia(UploadMediaData $data): Media
    {
        return (new UploadMediaAction($this->entity, $data))->handle();
    }

    public function updateMedia(UpdateMediaData $data): void
    {
        (new UpdateMediaAction($this->entity, $data))->handle();
    }

    public function deleteMedia(DeleteMediaData $data): void
    {
        (new DeleteMediaAction($this->entity, $data))->handle();
    }

    public function deleteMediaList(DeleteMediaListData $data): void
    {
        (new DeleteMediaListAction($this->entity, $data))->handle();
    }

    /** @return Collection<Media> */
    public function getMediaGallery(GetMediaGalleryData $data): Collection
    {
        return (new GetMediaGalleryAction($this->entity, $data))->handle();
    }

    /** @return Collection<Media> */
    public function uploadMediaGallery(UploadMediaGalleryData $data): Collection
    {
        return (new UploadMediaGalleryAction($this->entity, $data))->handle();
    }

    public function clearMediaGallery(ClearMediaGalleryData $data): self
    {
        (new ClearMediaGalleryAction($this->entity, $data))->handle();

        return $this;
    }
}
