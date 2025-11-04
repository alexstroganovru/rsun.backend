<?php

declare(strict_types=1);

namespace Shop\Order\Module\Repositories\Contracts;

use Shop\Coupon\Module\Entities\Coupon;
use Shop\Coupon\Module\Repositories\Contracts\CouponRepositoryContract;
use Shop\Order\Module\Data\OrderCoupon\CreateOrderCouponData;
use Shop\Order\Module\Data\OrderCoupon\UpdateOrderCouponData;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Entities\OrderCoupon;

interface OrderCouponRepositoryContract
{
    public function realCoupon(): CouponRepositoryContract;

    // ---

    public function existsById(Order $order, string $orderCouponId): bool;

    public function existsByCouponId(Order $order, string $couponId): bool;

    public function findById(Order $order, string $orderCouponId): OrderCoupon;

    public function findByCouponId(Order $order, string $couponId): OrderCoupon;

    public function load(Order $order, string|array $relationship = []): Order;

    public function create(Order $order, CreateOrderCouponData $data): OrderCoupon;

    public function attach(Order $order, Coupon $coupon): OrderCoupon;

    public function update(
        Order $order,
        OrderCoupon $orderCoupon,
        UpdateOrderCouponData $data
    ): void;

    public function updateAppliedValue(
        Order $order,
        OrderCoupon $orderCoupon,
        int $appliedValue
    ): void;

    public function syncProductList(
        Order $order,
        OrderCoupon $orderCoupon,
        array $productListSyncData
    ): void;

    public function deleteById(Order $order, string $orderCouponId): void;

    public function deleteByCouponId(Order $order, string $couponId): void;

    public function deleteAll(Order $order): void;
}
