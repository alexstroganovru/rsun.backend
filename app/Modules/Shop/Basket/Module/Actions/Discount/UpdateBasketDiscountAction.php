<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Actions\Discount;

use Shop\Basket\Module\Data\BasketDiscount\UpdateBasketDiscountData;
use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Entities\BasketDiscount;

final class UpdateBasketDiscountAction extends AbstractBasketDiscountAction
{
    public function __construct(
        public Basket $basket,
        public BasketDiscount $basketDiscount,
        public UpdateBasketDiscountData $data
    ) {
        parent::__construct($basket);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->discount()->update($this->basket, $this->basketDiscount, $this->data);
    }
}
