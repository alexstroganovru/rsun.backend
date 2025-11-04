<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Product;

use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Entities\OrderProduct;
use Shop\Order\Module\Exceptions\Rule\OrderProduct\OrderProductMinimalNotMultipleQuantity;
use Shop\Order\Module\Exceptions\Rule\OrderProduct\OrderProductOutStock;
use Shop\Order\Module\Exceptions\Rule\OrderProduct\OrderProductQuantityIsZero;
use Shop\Order\Module\Exceptions\Rule\OrderProduct\OrderProductRootDisableAddInOrder;
use Shop\Order\Module\Exceptions\Rule\OrderProduct\OrderProductStockLimitHasBeenExceeded;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Enums\ProductStatusEnum;
use Shop\Product\Module\Exceptions\Entity\Product\ProductNotFound;

final class SyncOrderProductAction extends AbstractOrderProductAction
{
    private bool $change = false;

    public function __construct(
        public Order $order,
        public OrderProduct $orderProduct
    ) {
        parent::__construct($order);
    }

    public function handle(): bool
    {
        $this->validate();

        $this->order->productList
            ->each(fn (OrderProduct $orderProduct) => $this->syncOrderProduct($orderProduct));

        return $this->change;
    }

    private function syncOrderProduct(OrderProduct $orderProduct): void
    {
        $this->validateOrderProduct($orderProduct);

        $this->change = true;
    }

    private function validateOrderProduct(OrderProduct $orderProduct): void
    {
        $orderProduct->quantity <= 0 && throw new OrderProductQuantityIsZero();

        if (! $orderProduct->has_product) {
            return;
        }

        $orderProduct->product === null && throw new ProductNotFound();

        $this->validateProduct($orderProduct->product, $orderProduct->quantity);
    }

    private function validateProduct(Product $product, int $quantity): void
    {
        ProductStatusEnum::checkDisableAddInOrder($product->{ProductDictionary::FIELD_STATUS}) &&
        throw new OrderProductRootDisableAddInOrder();

        ($product->in_stock < $product->minimal) && throw new OrderProductOutStock();

        ($quantity % $product->minimal !== 0) && throw new OrderProductMinimalNotMultipleQuantity();

        ($quantity > $product->in_stock) && throw new OrderProductStockLimitHasBeenExceeded();

        // TODO: Добавить это в один класс валидатора повторяется с CreateOrderProductAction::validateProduct()
    }
}
