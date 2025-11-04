<?php

declare(strict_types=1);

namespace Media\Default\Module\Actions\Media;

use Media\Default\Module\Actions\AbstractAction;
use Media\Default\Module\Data\Media\GetMediaData;
use Media\Default\Module\Entities\Contracts\HasMedia;
use Media\Default\Module\Entities\Media;
use Media\Default\Module\Exceptions\Entity\MediaNotFound;

class GetMediaAction extends AbstractAction
{
    public function __construct(
        public HasMedia $entity,
        public GetMediaData $data,
    ) {
        parent::__construct($entity);
    }

    public function handle(): Media
    {
        if ($this->data->mediaId !== null) {
            return $this->repository->findById($this->entity, $this->data->mediaId);
        }

        if ($this->data->collection !== null) {
            return $this->repository->findBySlug($this->entity, $this->data->collection);
        }

        throw new MediaNotFound();
    }
}
