<?php

declare(strict_types=1);

namespace Media\Default\Module\Actions\Gallery;

use Illuminate\Support\Collection;
use Media\Default\Module\Actions\AbstractAction;
use Media\Default\Module\Data\Gallery\GetMediaGalleryData;
use Media\Default\Module\Entities\Contracts\HasMedia;
use Media\Default\Module\Entities\Media;
use Media\Default\Module\Exceptions\Entity\MediaGalleryNotFound;

class GetMediaGalleryAction extends AbstractAction
{
    public function __construct(
        public HasMedia $entity,
        public GetMediaGalleryData $data,
    ) {
        parent::__construct($entity);
    }

    /** @return Collection<Media> */
    public function handle(): Collection
    {
        if ($this->data->collection !== null) {
            return $this->repository->findGalleryBySlug($this->entity, $this->data->collection);
        }

        throw new MediaGalleryNotFound();
    }
}
