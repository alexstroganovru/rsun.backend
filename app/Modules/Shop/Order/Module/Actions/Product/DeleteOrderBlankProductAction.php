<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Product;

use Shop\Order\Module\Data\OrderProduct\DeleteOrderBlankProductData;
use Shop\Order\Module\Entities\Order;

final class DeleteOrderBlankProductAction extends AbstractOrderProductAction
{
    public function __construct(
        public Order $order,
        public DeleteOrderBlankProductData $data
    ) {
        parent::__construct($order);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->product()->deleteById($this->order, $this->data->id);
    }
}
