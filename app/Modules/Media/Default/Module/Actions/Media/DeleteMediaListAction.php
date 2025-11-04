<?php

declare(strict_types=1);

namespace Media\Default\Module\Actions\Media;

use Media\Default\Module\Actions\AbstractAction;
use Media\Default\Module\Data\Media\DeleteMediaData;
use Media\Default\Module\Data\Media\DeleteMediaListData;
use Media\Default\Module\Entities\Contracts\HasMedia;

class DeleteMediaListAction extends AbstractAction
{
    public function __construct(
        public HasMedia $entity,
        public DeleteMediaListData $data,
    ) {
        parent::__construct($entity);
    }

    public function handle(): void
    {
        collect($this->data->mediaIdList)
            ->each(fn (string $mediaId) => (new DeleteMediaAction(
                $this->entity,
                DeleteMediaData::from(['mediaId' => $mediaId])
            ))->handle());
    }
}
