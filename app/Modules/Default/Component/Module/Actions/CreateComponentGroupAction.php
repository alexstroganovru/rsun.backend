<?php

declare(strict_types=1);

namespace Default\Component\Module\Actions;

use Default\Component\Module\Data\ComponentGroup\CreateComponentGroupData;
use Default\Component\Module\Entities\ComponentGroup;

final class CreateComponentGroupAction extends AbstractAction
{
    public function __construct(public CreateComponentGroupData $data)
    {
        parent::__construct();
    }

    public function handle(): ComponentGroup
    {
        return $this->repository->group()->create($this->data);
    }
}
