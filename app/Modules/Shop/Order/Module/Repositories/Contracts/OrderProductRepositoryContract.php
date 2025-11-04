<?php

declare(strict_types=1);

namespace Shop\Order\Module\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Shop\Order\Module\Data\OrderProduct\AddOrderProductData;
use Shop\Order\Module\Data\OrderProduct\CreateOrderProductData;
use Shop\Order\Module\Data\OrderProduct\UpdateOrderProductData;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Entities\OrderProduct;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Repositories\Contracts\ProductRepositoryContract;

interface OrderProductRepositoryContract
{
    public function realProduct(): ProductRepositoryContract;

    // ---

    public function existsById(Order $order, string $orderProductId): bool;

    public function existsByProductId(Order $order, string $productId): bool;

    public function findById(Order $order, string $orderProductId): OrderProduct;

    public function findByProductId(Order $order, string $productId): OrderProduct;

    public function findByProductTitle(Order $order, string $title): OrderProduct;

    public function getListByProductId(Order $order, array $productIdList): Collection;

    public function load(Order $order, string|array $relationship = []): Order;

    public function fresh(Order $order, OrderProduct $orderProduct): OrderProduct;

    public function create(Order $order, CreateOrderProductData $data): OrderProduct;

    public function add(Order $order, AddOrderProductData $data): OrderProduct;

    public function attach(Order $order, Product $product): OrderProduct;

    public function update(
        Order $order,
        OrderProduct $orderProduct,
        UpdateOrderProductData $data
    ): void;

    public function updateQuantity(
        Order $order,
        OrderProduct $orderProduct,
        int $quantity = 0
    ): void;

    public function deleteById(Order $order, string $orderProductId): void;

    public function deleteByProductId(Order $order, string $productId): void;

    public function deleteByProductIdList(Order $order, array $productIdList): void;

    public function deleteAll(Order $order): void;
}
