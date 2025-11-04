<?php

declare(strict_types=1);

namespace Shop\Order\Module\Repositories;

use DB;
use Shop\Basket\Module\Dictionaries\BasketDictionary;
use Shop\Order\Module\Data\Order\ChangeStatusOrderData;
use Shop\Order\Module\Data\Order\CreateOrderData;
use Shop\Order\Module\Dictionaries\OrderDictionary;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Exceptions\Entity\Order\OrderNotChangeStatus;
use Shop\Order\Module\Exceptions\Entity\Order\OrderNotCreated;
use Shop\Order\Module\Exceptions\Entity\Order\OrderNotFound;
use Shop\Order\Module\Repositories\Contracts\OrderContactRepositoryContract;
use Shop\Order\Module\Repositories\Contracts\OrderCouponRepositoryContract;
use Shop\Order\Module\Repositories\Contracts\OrderDiscountRepositoryContract;
use Shop\Order\Module\Repositories\Contracts\OrderInvoiceRepositoryContract;
use Shop\Order\Module\Repositories\Contracts\OrderProductRepositoryContract;
use Shop\Order\Module\Repositories\Contracts\OrderRepositoryContract;
use Throwable;

final readonly class OrderRepository extends AbstractRepository implements OrderRepositoryContract
{
    private array $defaultRelationships;

    public function __construct(
        public OrderContactRepositoryContract $contact,
        public OrderProductRepositoryContract $product,
        public OrderDiscountRepositoryContract $discount,
        public OrderCouponRepositoryContract $coupon,
        public OrderInvoiceRepositoryContract $invoice,
    ) {
        $this->defaultRelationships = [
            OrderDictionary::RELATIONSHIP_ORDER_CONTACT,

            OrderDictionary::RELATIONSHIP_ORDER_PRODUCT_LIST,
            OrderDictionary::RELATIONSHIP_ORDER_PRODUCT_LIST_WITH_PRODUCT,

            OrderDictionary::RELATIONSHIP_ORDER_COUPON_LIST,
            OrderDictionary::RELATIONSHIP_ORDER_COUPON_LIST_WITH_COUPON,

            OrderDictionary::RELATIONSHIP_ORDER_DISCOUNT_LIST,
            OrderDictionary::RELATIONSHIP_ORDER_DISCOUNT_LIST_WITH_DISCOUNT,

            OrderDictionary::RELATIONSHIP_ORDER_INVOICE_LIST,
        ];
    }

    public function contact(): OrderContactRepositoryContract
    {
        return $this->contact;
    }

    public function product(): OrderProductRepositoryContract
    {
        return $this->product;
    }

    public function discount(): OrderDiscountRepositoryContract
    {
        return $this->discount;
    }

    public function coupon(): OrderCouponRepositoryContract
    {
        return $this->coupon;
    }

    public function invoice(): OrderInvoiceRepositoryContract
    {
        return $this->invoice;
    }

    // ---

    public function existsById(string $orderId): bool
    {
        return Order::query()->whereKey($orderId)->exists();
    }

    public function findById(string $orderId): Order
    {
        return Order::query()->whereKey($orderId)->first() ?? throw new OrderNotFound();
    }

    public function fresh(Order $order): Order
    {
        $load = [];

        foreach ($this->defaultRelationships as $relationship) {
            $order->relationLoaded($relationship) && $load[] = $relationship;
        }

        ! blank($load) && $order->load($load);

        return $order;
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

    public function create(CreateOrderData $data): Order
    {
        try {
            return DB::transaction(static fn (): Order => Order::query()->create([
                BasketDictionary::FIELD_RELATION_ID => $data->basketId,
                ...$data->except('basketId', 'contact', 'invoice')->toArray(),
            ])->fresh());
        } catch (Throwable $e) {
            report($e);
            throw new OrderNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function changeStatus(Order $order, ChangeStatusOrderData $data): void
    {
        try {
            DB::transaction(static function () use ($order, $data): void {
                $order->update([OrderDictionary::FIELD_STATUS => $data->status]);
                $order->statusList()->create($data->toArray());
            });
        } catch (Throwable $e) {
            report($e);
            throw new OrderNotChangeStatus($e->getMessage(), previous: $e);
        }
    }
}
