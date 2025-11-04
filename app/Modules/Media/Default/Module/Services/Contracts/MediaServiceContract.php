<?php

declare(strict_types=1);

namespace Media\Default\Module\Services\Contracts;

use Illuminate\Support\Collection;
use Media\Default\Module\Data\Gallery\ClearMediaGalleryData;
use Media\Default\Module\Data\Gallery\GetMediaGalleryData;
use Media\Default\Module\Data\Gallery\UploadMediaGalleryData;
use Media\Default\Module\Data\Media\DeleteMediaData;
use Media\Default\Module\Data\Media\DeleteMediaListData;
use Media\Default\Module\Data\Media\GetMediaData;
use Media\Default\Module\Data\Media\UpdateMediaData;
use Media\Default\Module\Data\Media\UploadMediaData;
use Media\Default\Module\Entities\Media;

interface MediaServiceContract
{
    public function getMedia(GetMediaData $data): Media;

    public function uploadMedia(UploadMediaData $data): Media;

    public function updateMedia(UpdateMediaData $data): void;

    public function deleteMedia(DeleteMediaData $data): void;

    public function deleteMediaList(DeleteMediaListData $data): void;

    /** @return Collection<Media> */
    public function getMediaGallery(GetMediaGalleryData $data): Collection;

    /** @return Collection<Media> */
    public function uploadMediaGallery(UploadMediaGalleryData $data): Collection;

    public function clearMediaGallery(ClearMediaGalleryData $data): self;
}
