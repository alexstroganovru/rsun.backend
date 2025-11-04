<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Actions\Product;

use Shop\Basket\Module\Data\BasketProduct\CreateBasketProductData;
use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Entities\BasketProduct;
use Shop\Basket\Module\Exceptions\Entity\BasketProduct\BasketProductNotFound;

final class AddBasketBlankProductAction extends AbstractBasketProductAction
{
    public function __construct(
        public Basket $basket,
        public CreateBasketProductData $data
    ) {
        parent::__construct($basket);
    }

    public function handle(): BasketProduct
    {
        $this->validate();

        try {
            $basketProduct = $this->repository->product()->findByProductTitle($this->basket, $this->data->title);

            $this->repository->product()->updateQuantity($this->basket, $basketProduct, $this->data->quantity);

            return $basketProduct;
        } catch (BasketProductNotFound) {
            return $this->repository->product()->create($this->basket, $this->data);
        }
    }
}
