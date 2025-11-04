<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Product;

final class ClearOrderProductListAction extends AbstractOrderProductAction
{
    public function handle(): void
    {
        $this->validate();

        $this->repository->product()->deleteAll($this->order);
    }
}
