<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Product;

use Shop\Order\Module\Data\OrderProduct\CreateOrderProductData;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Entities\OrderProduct;
use Shop\Order\Module\Exceptions\Entity\OrderProduct\OrderProductNotFound;

final class AddOrderBlankProductAction extends AbstractOrderProductAction
{
    public function __construct(
        public Order $order,
        public CreateOrderProductData $data
    ) {
        parent::__construct($order);
    }

    public function handle(): OrderProduct
    {
        $this->validate();

        try {
            $orderProduct = $this->repository->product()->findByProductTitle($this->order, $this->data->title);

            $this->repository->product()->updateQuantity($this->order, $orderProduct, $this->data->quantity);

            return $orderProduct;
        } catch (OrderProductNotFound) {
            return $this->repository->product()->create($this->order, $this->data);
        }
    }
}
