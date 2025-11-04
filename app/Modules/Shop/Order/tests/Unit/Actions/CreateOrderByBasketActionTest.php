<?php

declare(strict_types=1);

use Payment\Invoice\Module\Entities\InvoiceItem;
use Shop\Basket\Module\Dictionaries\BasketDictionary;
use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Entities\BasketCoupon;
use Shop\Basket\Module\Entities\BasketDiscount;
use Shop\Basket\Module\Entities\BasketProduct;
use Shop\Basket\Module\Exceptions\Rule\Basket\BasketIsEmpty;
use Shop\Coupon\Module\Dictionaries\CouponDictionary;
use Shop\Discount\Module\Dictionaries\DiscountDictionary;
use Shop\Order\Module\Actions\CreateOrderByBasketAction;
use Shop\Order\Module\Data\Order\CreateOrderByBasketData;
use Shop\Order\Module\Entities\OrderProduct;
use Shop\Order\Module\Exceptions\Rule\Order\OrderAlreadyExists;
use Shop\Product\Module\Dictionaries\ProductDictionary;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-shop', 'module-order');

test('successfully create new full order byBasket', function (): void {
    /** @var Basket $basket */
    [$basket] = createFullBasket();
    $data = CreateOrderByBasketData::from(makeOrderData());

    $order = (new CreateOrderByBasketAction($basket, $data))->handle();

    expect($order->exists)->toBeTrue()
        ->and($order->getBasketId())->toBe($basket->getKey())
        ->and($order->contact->phone)->toBe($data->contact->phone)
        ->and($order->contact->email)->toBe($data->contact->email)
        ->and($order->contact->name)->toBe($data->contact->firstname)
        ->and($order->contact->lastname)->toBe($data->contact->lastname)
        ->and($order->productList)->toHaveCount($basket->productList->count())
        ->and($order->couponList)->toHaveCount($basket->couponList->count())
        ->and($order->discountList)->toHaveCount($basket->discountList->count())
        ->and($order->invoiceList)->toHaveCount(1);

    // ---

    $amountProducts = 0;
    $basket->productList->each(function (BasketProduct $basketProduct) use ($order, &$amountProducts): void {
        $orderProduct = $order->productList->firstWhere(ProductDictionary::FIELD_RELATION_ID, $basketProduct->getProductId());

        $amount = $basketProduct->price * $basketProduct->quantity;

        expect($basketProduct->title)->toBe($orderProduct->title)
            ->and($basketProduct->annotation)->toBe($orderProduct->annotation)
            ->and($basketProduct->price)->toBe($orderProduct->price)
            ->and($basketProduct->currency)->toBe($orderProduct->currency)
            ->and($basketProduct->quantity)->toBe($orderProduct->quantity)
            ->and($basketProduct->amount)->toBe($amount);

        $amountProducts += $amount;
    });

    $amountCoupons = 0;
    $basket->couponList->each(function (BasketCoupon $basketCoupon) use ($order, &$amountCoupons): void {
        $orderCoupon = $order->couponList->firstWhere(CouponDictionary::FIELD_RELATION_ID, $basketCoupon->getCouponId());

        expect($basketCoupon->getCouponId())->toBe($orderCoupon->getCouponId())
            ->and($basketCoupon->title)->toBe($orderCoupon->title)
            ->and($basketCoupon->applied_value)->toBe($orderCoupon->applied_value);
        // ->and($orderCoupon->productList)->toHaveCount($order->productList->count()); // TODO: раскомментировать когда сделаем сохранение в базу

        $amountCoupons += $orderCoupon->applied_value;
    });

    $amountDiscounts = 0;
    $basket->discountList->each(function (BasketDiscount $basketDiscount) use ($order, &$amountDiscounts): void {
        $orderDiscount = $order->discountList->firstWhere(DiscountDictionary::FIELD_RELATION_ID, $basketDiscount->getDiscountId());

        expect($basketDiscount->getDiscountId())->toBe($orderDiscount->getDiscountId())
            ->and($basketDiscount->title)->toBe($orderDiscount->title)
            ->and($basketDiscount->applied_value)->toBe($orderDiscount->applied_value);
        // ->and($orderDiscount->productList)->toHaveCount($order->productList->count()); // TODO: раскомментировать когда сделаем сохранение в базу

        $amountDiscounts += $orderDiscount->applied_value;
    });

    $amountTotals = $amountProducts - $amountCoupons - $amountDiscounts;
    expect($order->amounts->total)->toBe($amountTotals)
        ->and($order->amounts->products)->toBe($amountProducts)
        ->and($order->amounts->coupons)->toBe($amountCoupons)
        ->and($order->amounts->discounts)->toBe($amountDiscounts);

    // ---

    $invoice = $order->invoiceList->first();

    expect($invoice->type)->toBe($data->invoice->type)
        ->and($invoice->title)->toBe($data->invoice->title)
        ->and($invoice->itemList)->toHaveCount($order->productList->count());

    $order->productList->each(function (OrderProduct $orderProduct) use ($invoice): void {
        $invoiceItem = $invoice->itemList
            ->firstWhere(static function (InvoiceItem $invoiceItem) use ($orderProduct): bool {
                if ($orderProduct->getProductId() !== null) {
                    return $invoiceItem->getProductId() === $orderProduct->getProductId();
                }

                return $invoiceItem->getProductId() === null && $invoiceItem->title === $orderProduct->title;
            });

        expect($invoiceItem !== null)->toBeTrue()
            ->and($invoiceItem->getProductId())->toBe($orderProduct->getProductId())
            ->and($invoiceItem->title)->toBe($orderProduct->title)
            ->and($invoiceItem->price)->toBe($orderProduct->price)
            ->and($invoiceItem->currency)->toBe($orderProduct->currency)
            ->and($invoiceItem->quantity)->toBe($orderProduct->quantity);
    });

    expect($order->amounts->invoices)->toBe($amountTotals)
        ->and($invoice->amount)->toBe($amountTotals);
})
    ->skip('Because coupons and discounts are not yet implemented');

test('successfully create new order with contact without coupon and discount byBasket', function (): void {
    /** @var Basket $basket */
    [$basket] = createFullBasket(discountCount: 0, couponCount: 0);
    $data = CreateOrderByBasketData::from(makeOrderData());

    $order = (new CreateOrderByBasketAction($basket, $data))->handle();

    expect($order->exists)->toBeTrue()
        ->and($order->getBasketId())->toBe($basket->getKey())
        ->and($order->contact->phone)->toBe($data->contact->phone)
        ->and($order->contact->email)->toBe($data->contact->email)
        ->and($order->contact->firstname)->toBe($data->contact->firstname)
        ->and($order->contact->lastname)->toBe($data->contact->lastname)
        ->and($order->productList)->toHaveCount($basket->productList->count())
        ->and($order->couponList)->toHaveCount($basket->couponList->count())
        ->and($order->discountList)->toHaveCount($basket->discountList->count())
        ->and($order->invoiceList)->toHaveCount(1);

    // ---

    $amountProducts = 0;
    $basket->productList->each(function (BasketProduct $basketProduct) use ($order, &$amountProducts): void {
        $orderProduct = $order->productList->firstWhere(ProductDictionary::FIELD_RELATION_ID, $basketProduct->getProductId());

        $amount = $basketProduct->price * $basketProduct->quantity;

        expect($basketProduct->title)->toBe($orderProduct->title)
            ->and($basketProduct->annotation)->toBe($orderProduct->annotation)
            ->and($basketProduct->price)->toBe($orderProduct->price)
            ->and($basketProduct->currency)->toBe($orderProduct->currency)
            ->and($basketProduct->quantity)->toBe($orderProduct->quantity)
            ->and($basketProduct->amount)->toBe($amount);

        $amountProducts += $amount;
    });

    $amountCoupons = 0;
    $basket->couponList->each(function (BasketCoupon $basketCoupon) use ($order, &$amountCoupons): void {
        $orderCoupon = $order->couponList->firstWhere(CouponDictionary::FIELD_RELATION_ID, $basketCoupon->getCouponId());

        expect($basketCoupon->getCouponId())->toBe($orderCoupon->getCouponId())
            ->and($basketCoupon->title)->toBe($orderCoupon->title)
            ->and($basketCoupon->applied_value)->toBe($orderCoupon->applied_value);
        // ->and($orderCoupon->productList)->toHaveCount($order->productList->count()); // TODO: раскомментировать когда сделаем сохранение в базу

        $amountCoupons += $orderCoupon->applied_value;
    });

    $amountDiscounts = 0;
    $basket->discountList->each(function (BasketDiscount $basketDiscount) use ($order, &$amountDiscounts): void {
        $orderDiscount = $order->discountList->firstWhere(DiscountDictionary::FIELD_RELATION_ID, $basketDiscount->getDiscountId());

        expect($basketDiscount->getDiscountId())->toBe($orderDiscount->getDiscountId())
            ->and($basketDiscount->title)->toBe($orderDiscount->title)
            ->and($basketDiscount->applied_value)->toBe($orderDiscount->applied_value);
        // ->and($orderDiscount->productList)->toHaveCount($order->productList->count()); // TODO: раскомментировать когда сделаем сохранение в базу

        $amountDiscounts += $orderDiscount->applied_value;
    });

    $amountTotals = $amountProducts - $amountCoupons - $amountDiscounts;
    expect($order->amounts->total)->toBe($amountTotals)
        ->and($order->amounts->products)->toBe($amountProducts)
        ->and($order->amounts->coupons)->toBe($amountCoupons)
        ->and($order->amounts->discounts)->toBe($amountDiscounts);

    // ---

    $invoice = $order->invoiceList->first();

    expect($invoice->type)->toBe($data->invoice->type)
        ->and($invoice->title)->toBe($data->invoice->title)
        ->and($invoice->itemList)->toHaveCount($order->productList->count());

    $order->productList->each(function (OrderProduct $orderProduct) use ($invoice): void {
        $invoiceItem = $invoice->itemList
            ->firstWhere(static function (InvoiceItem $invoiceItem) use ($orderProduct): bool {
                if ($orderProduct->getProductId() !== null) {
                    return $invoiceItem->getProductId() === $orderProduct->getProductId();
                }

                return $invoiceItem->getProductId() === null && $invoiceItem->title === $orderProduct->title;
            });

        expect($invoiceItem !== null)->toBeTrue()
            ->and($invoiceItem->getProductId())->toBe($orderProduct->getProductId())
            ->and($invoiceItem->title)->toBe($orderProduct->title)
            ->and($invoiceItem->price)->toBe($orderProduct->price)
            ->and($invoiceItem->currency)->toBe($orderProduct->currency)
            ->and($invoiceItem->quantity)->toBe($orderProduct->quantity);
    });

    expect($order->amounts->invoices)->toBe($amountTotals)
        ->and($invoice->amount)->toBe($amountTotals);
});

test('successfully create new order with contact without coupon byBasket', function (): void {
    /** @var Basket $basket */
    [$basket] = createFullBasket(couponCount: 0);
    $data = CreateOrderByBasketData::from(makeOrderData());

    $order = (new CreateOrderByBasketAction($basket, $data))->handle();

    expect($order->exists)->toBeTrue()
        ->and($order->getBasketId())->toBe($basket->getKey())
        ->and($order->contact->phone)->toBe($data->contact->phone)
        ->and($order->contact->email)->toBe($data->contact->email)
        ->and($order->contact->name)->toBe($data->contact->firstname)
        ->and($order->contact->lastname)->toBe($data->contact->lastname)
        ->and($order->productList)->toHaveCount($basket->productList->count())
        ->and($order->discountList)->toHaveCount($basket->discountList->count())
        ->and($order->invoiceList)->toHaveCount(1);

    // ---

    $amountProducts = 0;
    $basket->productList->each(function (BasketProduct $basketProduct) use ($order, &$amountProducts): void {
        $orderProduct = $order->productList->firstWhere(ProductDictionary::FIELD_RELATION_ID, $basketProduct->getProductId());

        $amount = $basketProduct->price * $basketProduct->quantity;

        expect($basketProduct->title)->toBe($orderProduct->title)
            ->and($basketProduct->annotation)->toBe($orderProduct->annotation)
            ->and($basketProduct->price)->toBe($orderProduct->price)
            ->and($basketProduct->currency)->toBe($orderProduct->currency)
            ->and($basketProduct->quantity)->toBe($orderProduct->quantity)
            ->and($basketProduct->amount)->toBe($amount);

        $amountProducts += $amount;
    });

    $amountDiscounts = 0;
    $basket->discountList->each(function (BasketDiscount $basketDiscount) use ($order, &$amountDiscounts): void {
        $orderDiscount = $order->discountList->firstWhere(DiscountDictionary::FIELD_RELATION_ID, $basketDiscount->getDiscountId());

        expect($basketDiscount->getDiscountId())->toBe($orderDiscount->getDiscountId())
            ->and($basketDiscount->title)->toBe($orderDiscount->title)
            ->and($basketDiscount->applied_value)->toBe($orderDiscount->applied_value);
        // ->and($orderDiscount->productList)->toHaveCount($order->productList->count()); // TODO: раскомментировать когда сделаем сохранение в базу

        $amountDiscounts += $orderDiscount->applied_value;
    });

    $amountTotals = $amountProducts - $amountDiscounts;
    expect($order->amounts->total)->toBe($amountTotals)
        ->and($order->amounts->products)->toBe($amountProducts)
        ->and($order->amounts->discounts)->toBe($amountDiscounts);

    // ---

    $invoice = $order->invoiceList->first();

    expect($invoice->type)->toBe($data->invoice->type)
        ->and($invoice->title)->toBe($data->invoice->title)
        ->and($invoice->itemList)->toHaveCount($order->productList->count());

    $order->productList->each(function (OrderProduct $orderProduct) use ($invoice): void {
        $invoiceItem = $invoice->itemList
            ->firstWhere(static function (InvoiceItem $invoiceItem) use ($orderProduct): bool {
                if ($orderProduct->getProductId() !== null) {
                    return $invoiceItem->getProductId() === $orderProduct->getProductId();
                }

                return $invoiceItem->getProductId() === null && $invoiceItem->title === $orderProduct->title;
            });

        expect($invoiceItem !== null)->toBeTrue()
            ->and($invoiceItem->getProductId())->toBe($orderProduct->getProductId())
            ->and($invoiceItem->title)->toBe($orderProduct->title)
            ->and($invoiceItem->price)->toBe($orderProduct->price)
            ->and($invoiceItem->currency)->toBe($orderProduct->currency)
            ->and($invoiceItem->quantity)->toBe($orderProduct->quantity);
    });

    expect($order->amounts->invoices)->toBe($amountTotals)
        ->and($invoice->amount)->toBe($amountTotals);
})
    ->skip('Because discounts are not yet implemented');

test('successfully create new order with contact without discount byBasket', function (): void {
    /** @var Basket $basket */
    [$basket] = createFullBasket(discountCount: 0);
    $data = CreateOrderByBasketData::from(makeOrderData());

    $order = (new CreateOrderByBasketAction($basket, $data))->handle();

    expect($order->exists)->toBeTrue()
        ->and($order->getBasketId())->toBe($basket->getKey())
        ->and($order->contact->phone)->toBe($data->contact->phone)
        ->and($order->contact->email)->toBe($data->contact->email)
        ->and($order->contact->name)->toBe($data->contact->firstname)
        ->and($order->contact->lastname)->toBe($data->contact->lastname)
        ->and($order->productList)->toHaveCount($basket->productList->count())
        ->and($order->couponList)->toHaveCount($basket->couponList->count())
        ->and($order->invoiceList)->toHaveCount(1);

    // ---

    $amountProducts = 0;
    $basket->productList->each(function (BasketProduct $basketProduct) use ($order, &$amountProducts): void {
        $orderProduct = $order->productList->firstWhere(ProductDictionary::FIELD_RELATION_ID, $basketProduct->getProductId());

        $amount = $basketProduct->price * $basketProduct->quantity;

        expect($basketProduct->title)->toBe($orderProduct->title)
            ->and($basketProduct->annotation)->toBe($orderProduct->annotation)
            ->and($basketProduct->price)->toBe($orderProduct->price)
            ->and($basketProduct->currency)->toBe($orderProduct->currency)
            ->and($basketProduct->quantity)->toBe($orderProduct->quantity)
            ->and($basketProduct->amount)->toBe($amount);

        $amountProducts += $amount;
    });

    $amountCoupons = 0;
    $basket->couponList->each(function (BasketCoupon $basketCoupon) use ($order, &$amountCoupons): void {
        $orderCoupon = $order->couponList->firstWhere(CouponDictionary::FIELD_RELATION_ID, $basketCoupon->getCouponId());

        expect($basketCoupon->getCouponId())->toBe($orderCoupon->getCouponId())
            ->and($basketCoupon->title)->toBe($orderCoupon->title)
            ->and($basketCoupon->applied_value)->toBe($orderCoupon->applied_value);
        // ->and($orderCoupon->productList)->toHaveCount($order->productList->count()); // TODO: раскомментировать когда сделаем сохранение в базу

        $amountCoupons += $orderCoupon->applied_value;
    });

    $amountTotals = $amountProducts - $amountCoupons;
    expect($order->amounts->total)->toBe($amountTotals)
        ->and($order->amounts->products)->toBe($amountProducts)
        ->and($order->amounts->coupons)->toBe($amountCoupons);

    // ---

    $invoice = $order->invoiceList->first();

    expect($invoice->type)->toBe($data->invoice->type)
        ->and($invoice->title)->toBe($data->invoice->title)
        ->and($invoice->itemList)->toHaveCount($order->productList->count());

    $order->productList->each(function (OrderProduct $orderProduct) use ($invoice): void {
        $invoiceItem = $invoice->itemList
            ->firstWhere(static function (InvoiceItem $invoiceItem) use ($orderProduct): bool {
                if ($orderProduct->getProductId() !== null) {
                    return $invoiceItem->getProductId() === $orderProduct->getProductId();
                }

                return $invoiceItem->getProductId() === null && $invoiceItem->title === $orderProduct->title;
            });

        expect($invoiceItem !== null)->toBeTrue()
            ->and($invoiceItem->getProductId())->toBe($orderProduct->getProductId())
            ->and($invoiceItem->title)->toBe($orderProduct->title)
            ->and($invoiceItem->price)->toBe($orderProduct->price)
            ->and($invoiceItem->currency)->toBe($orderProduct->currency)
            ->and($invoiceItem->quantity)->toBe($orderProduct->quantity);
    });

    expect($order->amounts->invoices)->toBe($amountTotals)
        ->and($invoice->amount)->toBe($amountTotals);
})
    ->skip('Because coupons are not yet implemented');

test('should throw an error when creating order byBasket if basket product list is empty', function (): void {
    (new CreateOrderByBasketAction(createBasket(), CreateOrderByBasketData::from(makeOrderData())))->handle();
})
    ->throws(BasketIsEmpty::class);

test('should throw an error when creating order byBasket if basket has order', function (): void {
    /** @var Basket $basket */
    [$basket] = createFullBasket();
    createOrder()->forceFill([BasketDictionary::FIELD_RELATION_ID => $basket->getKey()])->save();

    (new CreateOrderByBasketAction($basket, CreateOrderByBasketData::from(makeOrderData())))->handle();
})
    ->throws(OrderAlreadyExists::class);
