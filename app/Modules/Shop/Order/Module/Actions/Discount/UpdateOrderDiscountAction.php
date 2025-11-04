<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Discount;

use Shop\Order\Module\Data\OrderDiscount\UpdateOrderDiscountData;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Entities\OrderDiscount;

final class UpdateOrderDiscountAction extends AbstractOrderDiscountAction
{
    public function __construct(
        public Order $order,
        public OrderDiscount $orderDiscount,
        public UpdateOrderDiscountData $data
    ) {
        parent::__construct($order);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->discount()->update($this->order, $this->orderDiscount, $this->data);
    }
}
