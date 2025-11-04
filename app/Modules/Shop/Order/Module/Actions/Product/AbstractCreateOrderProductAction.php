<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Product;

use Shop\Order\Module\Exceptions\Rule\OrderProduct\OrderProductMinimalNotMultipleQuantity;
use Shop\Order\Module\Exceptions\Rule\OrderProduct\OrderProductOutStock;
use Shop\Order\Module\Exceptions\Rule\OrderProduct\OrderProductRootDisableAddInOrder;
use Shop\Order\Module\Exceptions\Rule\OrderProduct\OrderProductStockLimitHasBeenExceeded;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Enums\ProductStatusEnum;

abstract class AbstractCreateOrderProductAction extends AbstractOrderProductAction
{
    protected ?Product $product = null;

    public function validate(): void
    {
        parent::validate();

        $this->validateProduct($this->product, $this->data->quantity);
    }

    private function validateProduct(Product $product, int $quantity): void
    {
        ProductStatusEnum::checkDisableAddInOrder($product->{ProductDictionary::FIELD_STATUS}) &&
        throw new OrderProductRootDisableAddInOrder();

        ($product->in_stock < $product->minimal) && throw new OrderProductOutStock();

        ($quantity % $product->minimal !== 0) && throw new OrderProductMinimalNotMultipleQuantity();

        ($quantity > $product->in_stock) && throw new OrderProductStockLimitHasBeenExceeded();

        // TODO: Добавить это в один класс валидатора повторяется с SyncOrderProductListAction::validateProduct()
    }
}
