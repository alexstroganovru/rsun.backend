<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Coupon;

use DB;
use Shop\Coupon\Module\Enums\CouponTypeEnum;
use Shop\Coupon\Module\Services\Contracts\CouponServiceContract;
use Shop\Coupon\Module\Services\CouponManager;
use Shop\Order\Module\Dictionaries\OrderCouponProductDictionary;
use Shop\Order\Module\Dictionaries\OrderProductDictionary;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Entities\OrderCoupon;
use Shop\Order\Module\Entities\OrderProduct;

final class SyncOrderCouponAction extends AbstractOrderCouponAction
{
    private CouponServiceContract $service;

    private int $totalAppliedValue = 0;

    private bool $change = false;

    public function __construct(
        public Order $order,
        public OrderCoupon $orderCoupon
    ) {
        parent::__construct($order);

        $this->service = CouponManager::service($orderCoupon->coupon);
    }

    public function handle(): bool
    {
        $this->validate();

        $this->totalAppliedValue = match ($this->orderCoupon->coupon->type) {
            CouponTypeEnum::PERCENTAGE => $this->service->calculateTotalApplied($this->order->amounts->products),
            default => $this->service->calculateTotalApplied(),
        };

        if (
            $this->orderCoupon->applied_value === $this->totalAppliedValue &&
            $this->orderCoupon->amount_applied_value === $this->totalAppliedValue
        ) {
            return $this->change;
        }

        return DB::transaction(function (): bool {
            $this->processProductList();

            $this->repository->coupon()
                ->updateAppliedValue($this->order, $this->orderCoupon, $this->totalAppliedValue);

            return $this->change = true;
        });
    }

    private function processProductList(): void
    {
        return; // TODO: удалить когда подсчет и сохранение в базу сделают

        $this->repository->coupon()->syncProductList(
            $this->order,
            $this->orderCoupon,
            $this->order->productList
                ->map(fn (OrderProduct $orderProduct): array => [
                    OrderProductDictionary::FIELD_RELATION_ID => $orderProduct->getKey(),
                    OrderCouponProductDictionary::FIELD_APPLIED_VALUE => $this->processProduct($orderProduct),
                ])
                ->toArray()
        );
    }

    private function processProduct(OrderProduct $orderProduct): int
    {
        return 0; // TODO: Добавить подсчет купона на единицу товара  вероятно совместно со скидками
    }
}
