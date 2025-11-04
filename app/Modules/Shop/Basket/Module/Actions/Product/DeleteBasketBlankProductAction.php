<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Actions\Product;

use Shop\Basket\Module\Data\BasketProduct\DeleteBasketBlankProductData;
use Shop\Basket\Module\Entities\Basket;

final class DeleteBasketBlankProductAction extends AbstractBasketProductAction
{
    public function __construct(
        public Basket $basket,
        public DeleteBasketBlankProductData $data
    ) {
        parent::__construct($basket);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->product()->deleteById($this->basket, $this->data->id);
    }
}
