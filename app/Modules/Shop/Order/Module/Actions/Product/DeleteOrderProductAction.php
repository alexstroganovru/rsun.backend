<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Product;

use Shop\Order\Module\Data\OrderProduct\DeleteOrderProductData;
use Shop\Order\Module\Entities\Order;

final class DeleteOrderProductAction extends AbstractOrderProductAction
{
    public function __construct(
        public Order $order,
        public DeleteOrderProductData $data
    ) {
        parent::__construct($order);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->product()->deleteByProductId($this->order, $this->data->productId);
    }
}
