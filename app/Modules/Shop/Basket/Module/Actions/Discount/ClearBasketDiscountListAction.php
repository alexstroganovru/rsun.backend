<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Actions\Discount;

use Shop\Basket\Module\Exceptions\Rule\Basket\BasketIsEmpty;

final class ClearBasketDiscountListAction extends AbstractBasketDiscountAction
{
    public function handle(): void
    {
        try {
            $this->validate();
        } catch (BasketIsEmpty) {
            // ---
        }

        $this->repository->discount()->deleteAll($this->basket);
    }
}
