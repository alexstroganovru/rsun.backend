<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions;

use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Entities\BasketCoupon;
use Shop\Basket\Module\Entities\BasketDiscount;
use Shop\Basket\Module\Entities\BasketProduct;
use Shop\Basket\Module\Exceptions\Rule\Basket\BasketIsEmpty;
use Shop\Order\Module\Data\Order\CreateOrderByBasketData;
use Shop\Order\Module\Data\Order\CreateOrderData;
use Shop\Order\Module\Data\OrderCoupon\ApplyOrderCouponData;
use Shop\Order\Module\Data\OrderDiscount\ApplyOrderDiscountData;
use Shop\Order\Module\Data\OrderProduct\AddOrderProductData;
use Shop\Order\Module\Data\OrderProduct\CreateOrderProductData;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Exceptions\Rule\Order\OrderAlreadyExists;
use Shop\Order\Module\Services\Contracts\OrderServiceContract;
use Shop\Order\Module\Services\OrderManager;

final class CreateOrderByBasketAction extends AbstractAction
{
    private OrderServiceContract $service;

    public function __construct(
        public Basket $basket,
        public ?CreateOrderByBasketData $data = null,
    ) {
        parent::__construct();
    }

    public function handle(): Order
    {
        $this->validate();

        $this->service = OrderManager::byNew(CreateOrderData::from([
            'basketId' => $this->basket->getKey(),
            ...($this->data !== null ? $this->data->toArray() : []),
        ]));

        $this->basket->productList->each(fn (BasketProduct $basketProduct) => $this->handleProduct($basketProduct));
        $this->basket->couponList->each(fn (BasketCoupon $basketCoupon) => $this->handleCoupon($basketCoupon));
        $this->basket->discountList->each(fn (BasketDiscount $basketDiscount) => $this->handleDiscount($basketDiscount));

        $this->service->refresh(); // TODO: костыль. Нужно найти причину почему не обновляется данные по последнему товару если скидки и купона нету

        return $this->service->get();
    }

    public function validate(): void
    {
        $this->basket->productList->isEmpty() && throw new BasketIsEmpty();

        $this->basket->has_order && throw new OrderAlreadyExists();
    }

    private function handleProduct(BasketProduct $product): void
    {
        $data = [
            'productId' => $product->getProductId(),
            'quantity' => $product->quantity,

            'title' => $product->title,
            'annotation' => $product->annotation,

            'price' => $product->price,
            // 'basePrice' => $product->basePrice, // TODO: добавить сохранения base_price
            'currency' => $product->currency,
        ];

        $product->has_product ?
            $this->service->addProduct(AddOrderProductData::from($data)) :
            $this->service->addBlankProduct(CreateOrderProductData::from($data));
    }

    private function handleCoupon(BasketCoupon $coupon): void
    {
        $this->service->applyCoupon(ApplyOrderCouponData::from(['couponId' => $coupon->getCouponId()]));
    }

    private function handleDiscount(BasketDiscount $discount): void
    {
        $this->service->applyDiscount(ApplyOrderDiscountData::from(['discountId' => $discount->getDiscountId()]));
    }
}
