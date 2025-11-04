<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Discount;

use Shop\Discount\Module\Dictionaries\DiscountDictionary;
use Shop\Discount\Module\Entities\Discount;
use Shop\Discount\Module\Enums\DiscountTypeEnum;
use Shop\Discount\Module\Services\DiscountManager;
use Shop\Order\Module\Data\OrderDiscount\ApplyOrderDiscountData;
use Shop\Order\Module\Data\OrderDiscount\CreateOrderDiscountData;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Entities\OrderDiscount;
use Shop\Order\Module\Exceptions\Rule\OrderDiscount\OrderDiscountAlreadyApplied;
use Shop\Order\Module\Exceptions\Rule\OrderDiscount\OrderDiscountMultiNotAllowed;

final class ApplyOrderDiscountAction extends AbstractOrderDiscountAction
{
    private ?Discount $discount = null;

    public function __construct(
        public Order $order,
        public ApplyOrderDiscountData $data
    ) {
        parent::__construct($order);
    }

    public function handle(): OrderDiscount
    {
        $this->discount = $this->repository->discount()->realDiscount()->findById($this->data->discountId);

        $this->validate();

        return $this->createOrderDiscount();
    }

    public function validate(): void
    {
        parent::validate();

        $this->order->discountList->firstWhere(DiscountDictionary::FIELD_RELATION_ID, $this->discount->getKey()) &&
        throw new OrderDiscountAlreadyApplied();

        ((! $this->discount->is_multi && $this->order->discountList->isNotEmpty()) ||
            $this->order->discountList->contains(DiscountDictionary::FIELD_IS_MULTI, false)
        ) && throw new OrderDiscountMultiNotAllowed();

        // TODO: Implement check order discount rules
    }

    private function createOrderDiscount(): OrderDiscount
    {
        $service = DiscountManager::service($this->discount);

        return (new CreateOrderDiscountAction($this->order, CreateOrderDiscountData::from([
            'discountId' => $this->discount->getKey(),
            'title' => $this->discount->title,
            'appliedValue' => match ($this->discount->type) {
                DiscountTypeEnum::PERCENTAGE => $service->calculateTotalApplied($this->order->amounts->products),
                default => $service->calculateTotalApplied(),
            },
        ])))->handle();
    }
}
