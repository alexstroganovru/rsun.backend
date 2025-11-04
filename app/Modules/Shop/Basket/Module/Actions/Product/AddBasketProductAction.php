<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Actions\Product;

use Shop\Basket\Module\Data\BasketProduct\AddBasketProductData;
use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Entities\BasketProduct;
use Shop\Basket\Module\Exceptions\Entity\BasketProduct\BasketProductNotFound;

final class AddBasketProductAction extends AbstractCreateBasketProductAction
{
    public function __construct(
        public Basket $basket,
        public AddBasketProductData $data
    ) {
        parent::__construct($basket);
    }

    public function handle(): BasketProduct
    {
        $this->product = $this->repository->product()->realProduct()->findById($this->data->productId);

        $this->validate();

        try {
            $basketProduct = $this->repository->product()->findByProductId($this->basket, $this->product->getKey());

            $this->repository->product()->updateQuantity($this->basket, $basketProduct, $this->data->quantity);

            return $this->repository->product()->fresh($this->basket, $basketProduct);
        } catch (BasketProductNotFound) {
            return $this->repository->product()->add($this->basket, $this->data);
        }
    }
}
