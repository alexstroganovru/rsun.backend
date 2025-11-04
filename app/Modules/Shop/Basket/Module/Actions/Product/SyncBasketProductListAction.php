<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Actions\Product;

use Shop\Basket\Module\Data\BasketProduct\DeleteBasketBlankProductData;
use Shop\Basket\Module\Data\BasketProduct\UpdateBasketProductData;
use Shop\Basket\Module\Entities\BasketProduct;
use Shop\Basket\Module\Exceptions\Rule\Basket\BasketDisableChange;
use Shop\Basket\Module\Exceptions\Rule\BasketProduct\BasketProductMinimalNotMultipleQuantity;
use Shop\Basket\Module\Exceptions\Rule\BasketProduct\BasketProductOutStock;
use Shop\Basket\Module\Exceptions\Rule\BasketProduct\BasketProductQuantityIsZero;
use Shop\Basket\Module\Exceptions\Rule\BasketProduct\BasketProductRootDisableAddInBasket;
use Shop\Basket\Module\Exceptions\Rule\BasketProduct\BasketProductStockLimitHasBeenExceeded;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Enums\ProductStatusEnum;
use Shop\Product\Module\Exceptions\Entity\Product\ProductNotFound;

final class SyncBasketProductListAction extends AbstractBasketProductAction
{
    private bool $change = false;

    public function handle(): bool
    {
        if ($this->basket->productList->isEmpty()) {
            return $this->change;
        }

        try {
            $this->validate();

            $this->processProductList();
        } catch (BasketDisableChange) {
            // ---
        }

        return $this->change;
    }

    private function processProductList(): void
    {
        $this->basket->productList
            ->each(function (BasketProduct $basketProduct): void {
                try {
                    $this->syncBasketProduct($basketProduct);
                } catch (
                    ProductNotFound|
                    BasketProductRootDisableAddInBasket|
                    BasketProductQuantityIsZero|
                    BasketProductOutStock|
                    BasketProductMinimalNotMultipleQuantity|
                    BasketProductStockLimitHasBeenExceeded
                ) {
                    $this->deleteBasketProduct($basketProduct);
                }
            });
    }

    private function syncBasketProduct(BasketProduct $basketProduct): void
    {
        $basketProduct->quantity <= 0 && throw new BasketProductQuantityIsZero();

        if (! $basketProduct->has_product) {
            return;
        }

        $basketProduct->product === null && throw new ProductNotFound();

        $this->validateProduct($basketProduct->product, $basketProduct->quantity);

        $data = UpdateBasketProductData::from([
            'title' => $basketProduct->product->title,
            'annotation' => $basketProduct->annotation,
            'price' => $basketProduct->product->price,
            'currency' => $basketProduct->product->currency,
            'quantity' => $basketProduct->quantity,
        ]);
        (new UpdateBasketProductAction($this->basket, $basketProduct, $data))->handle();

        $this->change = true;
    }

    private function validateProduct(Product $product, int $quantity): void
    {
        ProductStatusEnum::checkDisabledAddInBasket($product->{ProductDictionary::FIELD_STATUS}) &&
        throw new BasketProductRootDisableAddInBasket();

        ($product->in_stock < $product->minimal) && throw new BasketProductOutStock();

        ($quantity % $product->minimal !== 0) && throw new BasketProductMinimalNotMultipleQuantity();

        ($quantity > $product->in_stock) && throw new BasketProductStockLimitHasBeenExceeded();

        // TODO: Добавить это в один класс валидатора повторяется с CreateBasketProductAction::validateProduct()
    }

    private function deleteBasketProduct(BasketProduct $basketProduct): void
    {
        $data = DeleteBasketBlankProductData::fromEntity($basketProduct);
        (new DeleteBasketBlankProductAction($this->basket, $data))->handle();

        $this->change = true;
    }
}
