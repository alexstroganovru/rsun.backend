<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Discount;

use DB;
use Shop\Discount\Module\Enums\DiscountTypeEnum;
use Shop\Discount\Module\Services\Contracts\DiscountServiceContract;
use Shop\Discount\Module\Services\DiscountManager;
use Shop\Order\Module\Dictionaries\OrderDiscountProductDictionary;
use Shop\Order\Module\Dictionaries\OrderProductDictionary;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Entities\OrderDiscount;
use Shop\Order\Module\Entities\OrderProduct;

final class SyncOrderDiscountAction extends AbstractOrderDiscountAction
{
    private DiscountServiceContract $service;

    private int $totalAppliedValue = 0;

    private bool $change = false;

    public function __construct(
        public Order $order,
        public OrderDiscount $orderDiscount
    ) {
        parent::__construct($order);

        $this->service = DiscountManager::service($orderDiscount->discount);
    }

    public function handle(): bool
    {
        $this->validate();

        $this->totalAppliedValue = match ($this->orderDiscount->discount->type) {
            DiscountTypeEnum::PERCENTAGE => $this->service->calculateTotalApplied($this->order->amounts->products),
            default => $this->service->calculateTotalApplied(),
        };

        if (
            $this->orderDiscount->applied_value === $this->totalAppliedValue &&
            $this->orderDiscount->amount_applied_value === $this->totalAppliedValue
        ) {
            return $this->change;
        }

        return DB::transaction(function (): bool {
            $this->processProductList();

            $this->repository->discount()
                ->updateAppliedValue($this->order, $this->orderDiscount, $this->totalAppliedValue);

            return $this->change = true;
        });
    }

    private function processProductList(): void
    {
        return; // TODO: удалить когда подсчет и сохранение в базу сделают

        $this->repository->discount()->syncProductList(
            $this->order,
            $this->orderDiscount,
            $this->order->productList
                ->map(fn (OrderProduct $orderProduct): array => [
                    OrderProductDictionary::FIELD_RELATION_ID => $orderProduct->getKey(),
                    OrderDiscountProductDictionary::FIELD_APPLIED_VALUE => $this->processProduct($orderProduct),
                ])
                ->toArray()
        );
    }

    private function processProduct(OrderProduct $orderProduct): int
    {
        return 0; // TODO: Добавить подсчет скидки на единицу товара  вероятно совместно с купонами
    }
}
