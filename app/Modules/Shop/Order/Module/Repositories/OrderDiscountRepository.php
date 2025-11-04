<?php

declare(strict_types=1);

namespace Shop\Order\Module\Repositories;

use DB;
use Shop\Discount\Module\Dictionaries\DiscountDictionary;
use Shop\Discount\Module\Entities\Discount;
use Shop\Discount\Module\Repositories\Contracts\DiscountRepositoryContract;
use Shop\Order\Module\Data\OrderDiscount\CreateOrderDiscountData;
use Shop\Order\Module\Data\OrderDiscount\UpdateOrderDiscountData;
use Shop\Order\Module\Dictionaries\OrderDictionary;
use Shop\Order\Module\Dictionaries\OrderDiscountDictionary;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Entities\OrderDiscount;
use Shop\Order\Module\Exceptions\Entity\OrderDiscount\OrderDiscountNotCreated;
use Shop\Order\Module\Exceptions\Entity\OrderDiscount\OrderDiscountNotFound;
use Shop\Order\Module\Exceptions\Entity\OrderDiscount\OrderDiscountNotUpdated;
use Shop\Order\Module\Exceptions\Entity\OrderDiscount\OrderDiscountProductListNoSync;
use Shop\Order\Module\Repositories\Contracts\OrderDiscountRepositoryContract;
use Throwable;

final readonly class OrderDiscountRepository extends AbstractRepository implements OrderDiscountRepositoryContract
{
    private array $defaultRelationships;

    public function __construct(
        public DiscountRepositoryContract $realDiscount,
    ) {
        $this->defaultRelationships = [
            OrderDictionary::RELATIONSHIP_ORDER_DISCOUNT_LIST,
            OrderDictionary::RELATIONSHIP_ORDER_DISCOUNT_LIST_WITH_DISCOUNT,
            OrderDictionary::RELATIONSHIP_ORDER_DISCOUNT_LIST_WITH_PRODUCT_LIST,
        ];
    }

    public function realDiscount(): DiscountRepositoryContract
    {
        return $this->realDiscount;
    }

    // ---

    public function existsById(Order $order, string $orderDiscountId): bool
    {
        return $order->discountList()->whereKey($orderDiscountId)->exists();
    }

    public function existsByDiscountId(Order $order, string $discountId): bool
    {
        return $order->discountList()->where(DiscountDictionary::FIELD_RELATION_ID, $discountId)->exists();
    }

    public function findById(Order $order, string $orderDiscountId): OrderDiscount
    {
        return $order->discountList()->whereKey($orderDiscountId)
            ->first() ?? throw new OrderDiscountNotFound();
    }

    public function findByDiscountId(Order $order, string $discountId): OrderDiscount
    {
        return $order->discountList()->where(DiscountDictionary::FIELD_RELATION_ID, $discountId)
            ->first() ?? throw new OrderDiscountNotFound();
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

    public function create(Order $order, CreateOrderDiscountData $data): OrderDiscount
    {
        try {
            return $order->discountList()->create([
                DiscountDictionary::FIELD_RELATION_ID => $data->discountId,

                ...$data->except('discountId', 'appliedValue')->toArray(),
                OrderDiscountDictionary::FIELD_APPLIED_VALUE => $data->appliedValue,
            ]);
        } catch (Throwable $e) {
            report($e);
            throw new OrderDiscountNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function attach(Order $order, Discount $discount): OrderDiscount
    {
        return $this->create($order, CreateOrderDiscountData::fromEntity($discount));
    }

    public function update(
        Order $order,
        OrderDiscount $orderDiscount,
        UpdateOrderDiscountData $data
    ): void {
        $orderDiscount = $this->findById($order, $orderDiscount->getKey());

        try {
            $orderDiscount->update($data->toArray());
        } catch (Throwable $e) {
            report($e);
            throw new OrderDiscountNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function updateAppliedValue(
        Order $order,
        OrderDiscount $orderDiscount,
        int $appliedValue
    ): void {
        $orderDiscount = $this->findById($order, $orderDiscount->getKey());

        try {
            $orderDiscount->update([OrderDiscountDictionary::FIELD_APPLIED_VALUE => $appliedValue]);
        } catch (Throwable $e) {
            report($e);
            throw new OrderDiscountNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function syncProductList(
        Order $order,
        OrderDiscount $orderDiscount,
        array $productListSyncData
    ): void {
        // TODO: метод синхронизации productList'а для скидки нужно сделать
        $orderDiscount = $this->findById($order, $orderDiscount->getKey());

        try {
            DB::transaction(static function () use ($order, $orderDiscount, $productListSyncData): void {
                $discountListId = $order->discountList()->pluck(OrderDiscountDictionary::FIELD_ID);
                $order->discountList()->whereKey($discountListId)->delete();

                foreach ($productListSyncData as $syncData) {
                    $orderDiscount->productList()->create($syncData);
                }
            });
        } catch (Throwable $e) {
            report($e);
            throw new OrderDiscountProductListNoSync($e->getMessage(), previous: $e);
        }
    }

    public function deleteById(Order $order, string $orderDiscountId): void
    {
        $this->findById($order, $orderDiscountId)->delete();
    }

    public function deleteByDiscountId(Order $order, string $discountId): void
    {
        $this->findByDiscountId($order, $discountId)->delete();
    }

    public function deleteAll(Order $order): void
    {
        $discountListId = $order->discountList()->pluck(OrderDiscountDictionary::FIELD_ID);

        $order->discountList()->whereKey($discountListId)->delete();
    }
}
