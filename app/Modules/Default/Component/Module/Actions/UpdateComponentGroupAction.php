<?php

declare(strict_types=1);

namespace Default\Component\Module\Actions;

use Default\Component\Module\Data\ComponentGroup\UpdateComponentGroupData;
use Default\Component\Module\Entities\ComponentGroup;

final class UpdateComponentGroupAction extends AbstractComponentGroupAction
{
    public function __construct(
        public ComponentGroup $componentGroup,
        public UpdateComponentGroupData $data
    ) {
        parent::__construct($componentGroup);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->group()->update($this->componentGroup, $this->data);
    }
}
