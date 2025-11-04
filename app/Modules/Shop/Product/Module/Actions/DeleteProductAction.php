<?php

declare(strict_types=1);

namespace Shop\Product\Module\Actions;

final class DeleteProductAction extends AbstractProductAction
{
    public function handle(): void
    {
        $this->validate();

        $this->repository->delete($this->product);
    }
}
