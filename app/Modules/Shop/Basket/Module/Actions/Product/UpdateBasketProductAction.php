<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Actions\Product;

use Shop\Basket\Module\Data\BasketProduct\UpdateBasketProductData;
use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Entities\BasketProduct;

final class UpdateBasketProductAction extends AbstractBasketProductAction
{
    public function __construct(
        public Basket $basket,
        public BasketProduct $basketProduct,
        public UpdateBasketProductData $data
    ) {
        parent::__construct($basket);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->product()->update($this->basket, $this->basketProduct, $this->data);
    }
}
