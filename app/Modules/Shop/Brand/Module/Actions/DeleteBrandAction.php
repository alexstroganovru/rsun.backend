<?php

declare(strict_types=1);

namespace Shop\Brand\Module\Actions;

final class DeleteBrandAction extends AbstractBrandAction
{
    public function handle(): void
    {
        $this->validate();

        $this->repository->delete($this->brand);
    }
}
