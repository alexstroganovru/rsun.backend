<?php

declare(strict_types=1);

namespace Default\Component\Module\Actions;

use Default\Component\Module\Data\Component\CreateComponentData;
use Default\Component\Module\Entities\Component;

final class CreateComponentAction extends AbstractAction
{
    public function __construct(public CreateComponentData $data)
    {
        parent::__construct();
    }

    public function handle(): Component
    {
        return $this->repository->create($this->data);
    }
}
