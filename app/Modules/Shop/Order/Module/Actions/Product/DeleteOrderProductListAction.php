<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Product;

use Shop\Order\Module\Data\OrderProduct\DeleteOrderProductListData;
use Shop\Order\Module\Entities\Order;

final class DeleteOrderProductListAction extends AbstractOrderProductAction
{
    public function __construct(
        public Order $order,
        public DeleteOrderProductListData $data
    ) {
        parent::__construct($order);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->product()->deleteByProductIdList($this->order, $this->data->productIdList);
    }
}
