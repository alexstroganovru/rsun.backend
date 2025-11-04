<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Product;

use Shop\Order\Module\Data\OrderProduct\AddOrderProductData;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Entities\OrderProduct;
use Shop\Order\Module\Exceptions\Entity\OrderProduct\OrderProductNotFound;

final class AddOrderProductAction extends AbstractCreateOrderProductAction
{
    public function __construct(
        public Order $order,
        public AddOrderProductData $data
    ) {
        parent::__construct($order);
    }

    public function handle(): OrderProduct
    {
        $this->product = $this->repository->product()->realProduct()->findById($this->data->productId);

        $this->validate();

        try {
            $orderProduct = $this->repository->product()->findByProductId($this->order, $this->product->getKey());

            $this->repository->product()->updateQuantity($this->order, $orderProduct, $this->data->quantity);

            return $this->repository->product()->fresh($this->order, $orderProduct);
        } catch (OrderProductNotFound) {
            return $this->repository->product()->add($this->order, $this->data);
        }
    }
}
