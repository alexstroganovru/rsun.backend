<?php

declare(strict_types=1);

namespace Shop\Order\Module\Repositories\Contracts;

use Shop\Discount\Module\Entities\Discount;
use Shop\Discount\Module\Repositories\Contracts\DiscountRepositoryContract;
use Shop\Order\Module\Data\OrderDiscount\CreateOrderDiscountData;
use Shop\Order\Module\Data\OrderDiscount\UpdateOrderDiscountData;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Entities\OrderDiscount;

interface OrderDiscountRepositoryContract
{
    public function realDiscount(): DiscountRepositoryContract;

    // ---

    public function existsById(Order $order, string $orderDiscountId): bool;

    public function existsByDiscountId(Order $order, string $discountId): bool;

    public function findById(Order $order, string $orderDiscountId): OrderDiscount;

    public function findByDiscountId(Order $order, string $discountId): OrderDiscount;

    public function load(Order $order, string|array $relationship = []): Order;

    public function create(Order $order, CreateOrderDiscountData $data): OrderDiscount;

    public function attach(Order $order, Discount $discount): OrderDiscount;

    public function update(
        Order $order,
        OrderDiscount $orderDiscount,
        UpdateOrderDiscountData $data
    ): void;

    public function updateAppliedValue(
        Order $order,
        OrderDiscount $orderDiscount,
        int $appliedValue
    ): void;

    public function syncProductList(
        Order $order,
        OrderDiscount $orderDiscount,
        array $productListSyncData
    ): void;

    public function deleteById(Order $order, string $orderDiscountId): void;

    public function deleteByDiscountId(Order $order, string $discountId): void;

    public function deleteAll(Order $order): void;
}
