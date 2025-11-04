<?php

declare(strict_types=1);

namespace Project\Product\Module\Actions;

final class DeleteProjectProductAction extends AbstractProjectProductAction
{
    public function handle(): void
    {
        $this->validate();

        $this->repository->delete($this->project, $this->projectProduct);
    }
}
