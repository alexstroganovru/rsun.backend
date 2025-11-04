<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Actions\Product;

use Shop\Basket\Module\Exceptions\Rule\BasketProduct\BasketProductMinimalNotMultipleQuantity;
use Shop\Basket\Module\Exceptions\Rule\BasketProduct\BasketProductOutStock;
use Shop\Basket\Module\Exceptions\Rule\BasketProduct\BasketProductRootDisableAddInBasket;
use Shop\Basket\Module\Exceptions\Rule\BasketProduct\BasketProductStockLimitHasBeenExceeded;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Enums\ProductStatusEnum;

abstract class AbstractCreateBasketProductAction extends AbstractBasketProductAction
{
    protected ?Product $product = null;

    public function validate(): void
    {
        parent::validate();

        $this->validateProduct($this->product, $this->data->quantity);
    }

    private function validateProduct(Product $product, int $quantity): void
    {
        ProductStatusEnum::checkDisabledAddInBasket($product->{ProductDictionary::FIELD_STATUS}) &&
        throw new BasketProductRootDisableAddInBasket();

        ($product->in_stock < $product->minimal) && throw new BasketProductOutStock();

        ($quantity % $product->minimal !== 0) && throw new BasketProductMinimalNotMultipleQuantity();

        ($quantity > $product->in_stock) && throw new BasketProductStockLimitHasBeenExceeded();

        // TODO: Добавить это в один класс валидатора повторяется с RefreshBasketProductListAction::validateProduct()
    }
}
