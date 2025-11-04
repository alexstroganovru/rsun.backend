<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Actions\Product;

use Shop\Basket\Module\Data\BasketProduct\DeleteBasketProductListData;
use Shop\Basket\Module\Entities\Basket;

final class DeleteBasketProductListAction extends AbstractBasketProductAction
{
    public function __construct(
        public Basket $basket,
        public DeleteBasketProductListData $data
    ) {
        parent::__construct($basket);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->product()->deleteByProductIdList($this->basket, $this->data->productIdList);
    }
}
