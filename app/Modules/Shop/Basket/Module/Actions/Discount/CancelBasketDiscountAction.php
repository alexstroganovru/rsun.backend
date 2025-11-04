<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Actions\Discount;

use Shop\Basket\Module\Data\BasketDiscount\CancelBasketDiscountData;
use Shop\Basket\Module\Entities\Basket;

final class CancelBasketDiscountAction extends AbstractBasketDiscountAction
{
    public function __construct(
        public Basket $basket,
        public CancelBasketDiscountData $data
    ) {
        parent::__construct($basket);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->discount()->deleteByDiscountId($this->basket, $this->data->discountId);
    }
}
