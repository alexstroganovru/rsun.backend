<?php

declare(strict_types=1);

namespace Media\Default\Module\Actions\Media;

use Media\Default\Module\Actions\AbstractAction;
use Media\Default\Module\Data\Media\DeleteMediaData;
use Media\Default\Module\Entities\Contracts\HasMedia;
use Media\Default\Module\Exceptions\Entity\MediaNotFound;

class DeleteMediaAction extends AbstractAction
{
    public function __construct(
        public HasMedia $entity,
        public DeleteMediaData $data,
    ) {
        parent::__construct($entity);
    }

    public function handle(): void
    {
        if ($this->data->mediaId !== null) {
            $this->repository->deleteById($this->entity, $this->data->mediaId);
            return;
        }

        if ($this->data->collection !== null) {
            $this->repository->deleteBySlug($this->entity, $this->data->collection);
            return;
        }

        throw new MediaNotFound();
    }
}
