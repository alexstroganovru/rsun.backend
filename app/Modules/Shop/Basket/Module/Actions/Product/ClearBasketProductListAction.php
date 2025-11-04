<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Actions\Product;

final class ClearBasketProductListAction extends AbstractBasketProductAction
{
    public function handle(): void
    {
        $this->validate();

        $this->repository->product()->deleteAll($this->basket);
    }
}
