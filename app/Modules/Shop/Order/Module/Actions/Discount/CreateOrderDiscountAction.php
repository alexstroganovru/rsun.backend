<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Discount;

use Shop\Discount\Module\Dictionaries\DiscountDictionary;
use Shop\Order\Module\Data\OrderDiscount\CreateOrderDiscountData;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Entities\OrderDiscount;
use Shop\Order\Module\Exceptions\Rule\OrderDiscount\OrderDiscountAlreadyApplied;

final class CreateOrderDiscountAction extends AbstractOrderDiscountAction
{
    public function __construct(
        public Order $order,
        public CreateOrderDiscountData $data
    ) {
        parent::__construct($order);
    }

    public function handle(): OrderDiscount
    {
        $this->validate();

        return $this->repository->discount()->create($this->order, $this->data);
    }

    public function validate(): void
    {
        parent::validate();

        $this->order->discountList->firstWhere(DiscountDictionary::FIELD_RELATION_ID, $this->data->discountId) &&
        throw new OrderDiscountAlreadyApplied();
    }
}
