<?php

declare(strict_types=1);

namespace Media\Default\Module\Actions\Media;

use Media\Default\Module\Actions\AbstractAction;
use Media\Default\Module\Data\Media\UpdateMediaData;
use Media\Default\Module\Entities\Contracts\HasMedia;

class UpdateMediaAction extends AbstractAction
{
    public function __construct(
        public HasMedia $entity,
        public UpdateMediaData $data,
    ) {
        parent::__construct($entity);
    }

    public function handle(): void {}
}
