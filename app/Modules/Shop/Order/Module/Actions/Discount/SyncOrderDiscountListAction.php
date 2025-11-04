<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Discount;

use Shop\Order\Module\Entities\OrderDiscount;
use Shop\Order\Module\Exceptions\Entity\Order\OrderIsEmpty;
use Shop\Order\Module\Exceptions\Rule\OrderDiscount\OrderDiscountDisableChange;

final class SyncOrderDiscountListAction extends AbstractOrderDiscountAction
{
    private bool $change = false;

    public function handle(): bool
    {
        if ($this->order->discountList->isEmpty()) {
            return $this->change;
        }

        try {
            $this->processDiscountList();
        } catch (OrderIsEmpty) {
            $this->clearDiscountList();
        } catch (OrderDiscountDisableChange) {
            // ---
        }

        return $this->change;
    }

    private function clearDiscountList(): void
    {
        (new ClearOrderDiscountListAction($this->order))->handle();

        $this->change = true;
    }

    private function processDiscountList(): void
    {
        $this->change = $this->order->discountList->filter(
            fn (OrderDiscount $orderDiscount) => (new SyncOrderDiscountAction($this->order, $orderDiscount))->handle()
        )->isNotEmpty();
    }
}
