<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Product;

use Shop\Order\Module\Entities\OrderProduct;
use Shop\Order\Module\Exceptions\Rule\OrderProduct\OrderProductDisableChange;

final class SyncOrderProductListAction extends AbstractOrderProductAction
{
    private bool $change = false;

    public function handle(): bool
    {
        if ($this->order->productList->isEmpty()) {
            return $this->change;
        }

        try {
            $this->processProductList();
        } catch (OrderProductDisableChange) {
            // ---
        }

        return $this->change;
    }

    private function processProductList(): void
    {
        $this->change = $this->order->productList->filter(
            fn (OrderProduct $orderProduct) => (new SyncOrderProductAction($this->order, $orderProduct))->handle()
        )->isNotEmpty();
    }
}
