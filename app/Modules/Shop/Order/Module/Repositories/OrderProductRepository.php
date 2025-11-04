<?php

declare(strict_types=1);

namespace Shop\Order\Module\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Shop\Basket\Module\Exceptions\Entity\BasketProduct\BasketProductNotCreated;
use Shop\Order\Module\Data\OrderProduct\AddOrderProductData;
use Shop\Order\Module\Data\OrderProduct\CreateOrderProductData;
use Shop\Order\Module\Data\OrderProduct\UpdateOrderProductData;
use Shop\Order\Module\Dictionaries\OrderDictionary;
use Shop\Order\Module\Dictionaries\OrderProductDictionary;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Entities\OrderProduct;
use Shop\Order\Module\Exceptions\Entity\OrderProduct\OrderProductNotCreated;
use Shop\Order\Module\Exceptions\Entity\OrderProduct\OrderProductNotFound;
use Shop\Order\Module\Exceptions\Entity\OrderProduct\OrderProductNotUpdated;
use Shop\Order\Module\Repositories\Contracts\OrderProductRepositoryContract;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Repositories\Contracts\ProductRepositoryContract;
use Throwable;

final readonly class OrderProductRepository extends AbstractRepository implements OrderProductRepositoryContract
{
    private array $defaultRelationships;

    public function __construct(
        public ProductRepositoryContract $realProduct,
    ) {
        $this->defaultRelationships = [
            OrderDictionary::RELATIONSHIP_ORDER_PRODUCT_LIST,
            OrderDictionary::RELATIONSHIP_ORDER_PRODUCT_LIST_WITH_PRODUCT,
        ];
    }

    public function realProduct(): ProductRepositoryContract
    {
        return $this->realProduct;
    }

    // ---

    public function existsById(Order $order, string $orderProductId): bool
    {
        return $order->productList()->whereKey($orderProductId)->exists();
    }

    public function existsByProductId(Order $order, string $productId): bool
    {
        return $order->productList()->where(ProductDictionary::FIELD_RELATION_ID, $productId)->exists();
    }

    public function findById(Order $order, string $orderProductId): OrderProduct
    {
        return $order->productAllList()->whereKey($orderProductId)
            ->first() ?? throw new OrderProductNotFound();
    }

    public function findByProductId(Order $order, string $productId): OrderProduct
    {
        return $order->productList()->where(ProductDictionary::FIELD_RELATION_ID, $productId)
            ->first() ?? throw new OrderProductNotFound();
    }

    public function findByProductTitle(Order $order, string $title): OrderProduct
    {
        return $order->productList()->where(OrderProductDictionary::FIELD_TITLE, $title)
            ->first() ?? throw new OrderProductNotFound();
    }

    public function getListByProductId(Order $order, array $productIdList): Collection
    {
        return $order->productList()->whereIn(ProductDictionary::FIELD_RELATION_ID, $productIdList)->get();
    }

    public function load(Order $order, string|array $relationship = []): Order
    {
        if (is_string($relationship)) {
            $relationship = ! str_contains($relationship, ',') ? [$relationship] : explode(',', $relationship);
        }

        $relationship = array_map(static fn (string $element) => mb_trim($element), $relationship);

        $order->load(array_unique(array_merge($relationship, $this->defaultRelationships)));

        return $order;
    }

    public function fresh(Order $order, OrderProduct $orderProduct): OrderProduct
    {
        return $this->findById($order, $orderProduct->getKey());
    }

    public function create(Order $order, CreateOrderProductData $data): OrderProduct
    {
        try {
            return $order->productList()->create([
                OrderProductDictionary::FIELD_BASE_PRICE => $data->basePrice,
                ...$data->except('basePrice')->toArray(),
            ]);
        } catch (Throwable $e) {
            report($e);
            throw new OrderProductNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function add(Order $order, AddOrderProductData $data): OrderProduct
    {
        try {
            return $order->productList()->create([
                ProductDictionary::FIELD_RELATION_ID => $data->productId,
                OrderProductDictionary::FIELD_BASE_PRICE => $data->basePrice,
                ...$data->except('productId', 'basePrice')->toArray(),
            ]);
        } catch (Throwable $e) {
            report($e);
            throw new BasketProductNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function attach(Order $order, Product $product): OrderProduct
    {
        return $this->add($order, AddOrderProductData::fromEntity($product));
    }

    public function update(
        Order $order,
        OrderProduct $orderProduct,
        UpdateOrderProductData $data
    ): void {
        $orderProduct = $this->findById($order, $orderProduct->getKey());

        try {
            $orderProduct->update([
                OrderProductDictionary::FIELD_BASE_PRICE => $data->basePrice,
                ...$data->except('basePrice')->toArray(),
            ]);
        } catch (Throwable $e) {
            report($e);
            throw new OrderProductNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function updateQuantity(
        Order $order,
        OrderProduct $orderProduct,
        int $quantity = 0
    ): void {
        $orderProduct = $this->findById($order, $orderProduct->getKey());

        try {
            $orderProduct->update([OrderProductDictionary::FIELD_QUANTITY => max($quantity, 0)]);
        } catch (Throwable $e) {
            report($e);
            throw new OrderProductNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function deleteById(Order $order, string $orderProductId): void
    {
        $this->findById($order, $orderProductId)->update([OrderProductDictionary::FIELD_QUANTITY => 0]);
    }

    public function deleteByProductId(Order $order, string $productId): void
    {
        $this->findByProductId($order, $productId)->update([OrderProductDictionary::FIELD_QUANTITY => 0]);
    }

    public function deleteByProductIdList(Order $order, array $productIdList): void
    {
        $basketProductIdList = $this->getListByProductId($order, $productIdList)
            ->map(static fn (OrderProduct $orderProduct) => $orderProduct->getKey());

        $order->productList()->whereIn(OrderProductDictionary::FIELD_ID, $basketProductIdList)
            ->update([OrderProductDictionary::FIELD_QUANTITY => 0]);
    }

    public function deleteAll(Order $order): void
    {
        $productIdList = $order->productList()->pluck(OrderProductDictionary::FIELD_ID);

        $order->productList()->whereKey($productIdList)->update([OrderProductDictionary::FIELD_QUANTITY => 0]);
    }
}
