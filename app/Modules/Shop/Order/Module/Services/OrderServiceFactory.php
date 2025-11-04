<?php

declare(strict_types=1);

namespace Shop\Order\Module\Services;

use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Services\Contracts\OrderServiceContract;

final class OrderServiceFactory
{
    private Order $order;

    public function withModel(Order $order): self
    {
        $this->order = $order;

        return $this;
    }

    public function make(): OrderServiceContract
    {
        return new OrderService($this->order, OrderManager::repository());
        /*
        return app()->make(OrderServiceContract::class, [
            'order' => $this->order,
            'repository' => OrderManager::repository(),
        ]);
        // FIXME: NOT IDEAS WHY NOT WORKING
        */
    }
}
