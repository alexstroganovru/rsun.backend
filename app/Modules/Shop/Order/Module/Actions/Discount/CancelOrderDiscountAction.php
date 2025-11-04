<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Discount;

use Shop\Order\Module\Data\OrderDiscount\CancelOrderDiscountData;
use Shop\Order\Module\Entities\Order;

final class CancelOrderDiscountAction extends AbstractOrderDiscountAction
{
    public function __construct(
        public Order $order,
        public CancelOrderDiscountData $data
    ) {
        parent::__construct($order);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->discount()->deleteByDiscountId($this->order, $this->data->discountId);
    }
}
