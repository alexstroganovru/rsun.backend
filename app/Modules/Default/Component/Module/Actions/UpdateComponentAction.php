<?php

declare(strict_types=1);

namespace Default\Component\Module\Actions;

use Default\Component\Module\Data\Component\UpdateComponentData;
use Default\Component\Module\Entities\Component;

final class UpdateComponentAction extends AbstractComponentAction
{
    public function __construct(
        public Component $component,
        public UpdateComponentData $data
    ) {
        parent::__construct($component);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->update($this->component, $this->data);
    }
}
