<?php

declare(strict_types=1);

namespace Shop\Order\Module\Repositories\Contracts;

use Shop\Order\Module\Data\Order\ChangeStatusOrderData;
use Shop\Order\Module\Data\Order\CreateOrderData;
use Shop\Order\Module\Entities\Order;

interface OrderRepositoryContract
{
    public function contact(): OrderContactRepositoryContract;

    public function product(): OrderProductRepositoryContract;

    public function coupon(): OrderCouponRepositoryContract;

    public function discount(): OrderDiscountRepositoryContract;

    public function invoice(): OrderInvoiceRepositoryContract;

    // ---

    public function existsById(string $orderId): bool;

    public function findById(string $orderId): Order;

    public function fresh(Order $order): Order;

    public function load(Order $order, string|array $relationship = []): Order;

    public function create(CreateOrderData $data): Order;

    public function changeStatus(Order $order, ChangeStatusOrderData $data): void;
}
