<?php

declare(strict_types=1);

namespace Media\Image\Module\Actions\Image;

use Media\Default\Module\Data\Media\DeleteMediaListData;
use Media\Default\Module\Entities\Contracts\HasMedia;
use Media\Image\Module\Actions\AbstractAction;
use Media\Image\Module\Data\Image\DeleteImageListData;

class DeleteImageListAction extends AbstractAction
{
    public function __construct(
        public HasMedia $entity,
        public DeleteImageListData $data,
    ) {
        parent::__construct($entity);
    }

    public function handle(): void
    {
        $this->service->deleteMediaList(DeleteMediaListData::from(['mediaIdList' => $this->data->imageIdList]));
    }
}
