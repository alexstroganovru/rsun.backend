<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Discount;

use Shop\Order\Module\Exceptions\Entity\Order\OrderIsEmpty;

final class ClearOrderDiscountListAction extends AbstractOrderDiscountAction
{
    public function handle(): void
    {
        try {
            $this->validate();
        } catch (OrderIsEmpty) {
            // ---
        }

        $this->repository->discount()->deleteAll($this->order);
    }
}
