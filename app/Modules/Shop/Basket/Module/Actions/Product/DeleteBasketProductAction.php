<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Actions\Product;

use Shop\Basket\Module\Data\BasketProduct\DeleteBasketProductData;
use Shop\Basket\Module\Entities\Basket;

final class DeleteBasketProductAction extends AbstractBasketProductAction
{
    public function __construct(
        public Basket $basket,
        public DeleteBasketProductData $data
    ) {
        parent::__construct($basket);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->product()->deleteByProductId($this->basket, $this->data->productId);
    }
}
