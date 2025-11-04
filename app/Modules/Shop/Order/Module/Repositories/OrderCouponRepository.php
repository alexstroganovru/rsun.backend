<?php

declare(strict_types=1);

namespace Shop\Order\Module\Repositories;

use DB;
use Shop\Coupon\Module\Dictionaries\CouponDictionary;
use Shop\Coupon\Module\Entities\Coupon;
use Shop\Coupon\Module\Repositories\Contracts\CouponRepositoryContract;
use Shop\Order\Module\Data\OrderCoupon\CreateOrderCouponData;
use Shop\Order\Module\Data\OrderCoupon\UpdateOrderCouponData;
use Shop\Order\Module\Dictionaries\OrderCouponDictionary;
use Shop\Order\Module\Dictionaries\OrderDictionary;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Entities\OrderCoupon;
use Shop\Order\Module\Exceptions\Entity\OrderCoupon\OrderCouponNotCreated;
use Shop\Order\Module\Exceptions\Entity\OrderCoupon\OrderCouponNotFound;
use Shop\Order\Module\Exceptions\Entity\OrderCoupon\OrderCouponNotUpdated;
use Shop\Order\Module\Exceptions\Entity\OrderCoupon\OrderCouponProductListNoSync;
use Shop\Order\Module\Repositories\Contracts\OrderCouponRepositoryContract;
use Throwable;

final readonly class OrderCouponRepository extends AbstractRepository implements OrderCouponRepositoryContract
{
    private array $defaultRelationships;

    public function __construct(
        public CouponRepositoryContract $realCoupon,
    ) {
        $this->defaultRelationships = [
            OrderDictionary::RELATIONSHIP_ORDER_COUPON_LIST,
            OrderDictionary::RELATIONSHIP_ORDER_COUPON_LIST_WITH_COUPON,
            OrderDictionary::RELATIONSHIP_ORDER_COUPON_LIST_WITH_PRODUCT_LIST,
        ];
    }

    public function realCoupon(): CouponRepositoryContract
    {
        return $this->realCoupon;
    }

    // ---

    public function existsById(Order $order, string $orderCouponId): bool
    {
        return $order->couponList()->whereKey($orderCouponId)->exists();
    }

    public function existsByCouponId(Order $order, string $couponId): bool
    {
        return $order->couponList()->where(CouponDictionary::FIELD_RELATION_ID, $couponId)->exists();
    }

    public function findById(Order $order, string $orderCouponId): OrderCoupon
    {
        return $order->couponList()->whereKey($orderCouponId)
            ->first() ?? throw new OrderCouponNotFound();
    }

    public function findByCouponId(Order $order, string $couponId): OrderCoupon
    {
        return $order->couponList()->where(CouponDictionary::FIELD_RELATION_ID, $couponId)
            ->first() ?? throw new OrderCouponNotFound();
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

    public function create(Order $order, CreateOrderCouponData $data): OrderCoupon
    {
        try {
            return $order->couponList()->create([
                CouponDictionary::FIELD_RELATION_ID => $data->couponId,

                ...$data->except('couponId', 'appliedValue')->toArray(),
                OrderCouponDictionary::FIELD_APPLIED_VALUE => $data->appliedValue,
            ]);
        } catch (Throwable $e) {
            report($e);
            throw new OrderCouponNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function attach(Order $order, Coupon $coupon): OrderCoupon
    {
        return $this->create($order, CreateOrderCouponData::fromEntity($coupon));
    }

    public function update(
        Order $order,
        OrderCoupon $orderCoupon,
        UpdateOrderCouponData $data
    ): void {
        $orderCoupon = $this->findById($order, $orderCoupon->getKey());

        try {
            $orderCoupon->update($data->toArray());
        } catch (Throwable $e) {
            report($e);
            throw new OrderCouponNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function updateAppliedValue(
        Order $order,
        OrderCoupon $orderCoupon,
        int $appliedValue
    ): void {
        $orderCoupon = $this->findById($order, $orderCoupon->getKey());

        try {
            $orderCoupon->update([OrderCouponDictionary::FIELD_APPLIED_VALUE => $appliedValue]);
        } catch (Throwable $e) {
            report($e);
            throw new OrderCouponNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function syncProductList(
        Order $order,
        OrderCoupon $orderCoupon,
        array $productListSyncData
    ): void {
        // TODO: метод синхронизации productList'а для купона нужно сделать
        $orderCoupon = $this->findById($order, $orderCoupon->getKey());

        try {
            DB::transaction(static function () use ($order, $orderCoupon, $productListSyncData): void {
                $couponListId = $order->couponList()->pluck(OrderCouponDictionary::FIELD_ID);
                $order->couponList()->whereKey($couponListId)->delete();

                foreach ($productListSyncData as $syncData) {
                    $orderCoupon->productList()->create($syncData);
                }
            });
        } catch (Throwable $e) {
            report($e);
            throw new OrderCouponProductListNoSync($e->getMessage(), previous: $e);
        }
    }

    public function deleteById(Order $order, string $orderCouponId): void
    {
        $this->findById($order, $orderCouponId)->delete();
    }

    public function deleteByCouponId(Order $order, string $couponId): void
    {
        $this->findByCouponId($order, $couponId)->delete();
    }

    public function deleteAll(Order $order): void
    {
        $couponListId = $order->couponList()->pluck(OrderCouponDictionary::FIELD_ID);

        $order->couponList()->whereKey($couponListId)->delete();
    }
}
