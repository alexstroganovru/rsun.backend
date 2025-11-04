<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use Payment\Invoice\Module\Dictionaries\InvoiceDictionary;
use Payment\Invoice\Module\Dictionaries\InvoiceItemDictionary;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Enums\InvoiceStatusEnum;
use Payment\Invoice\Module\Enums\InvoiceTypeEnum;
use Payment\Invoice\Module\Exceptions\Rule\Invoice\InvoiceCannotBeDeleted;
use Payment\Invoice\Module\Exceptions\Rule\Invoice\InvoiceDisableChange;
use Shop\Coupon\Module\Dictionaries\CouponDictionary;
use Shop\Coupon\Module\Entities\Coupon;
use Shop\Coupon\Module\Enums\CouponTypeEnum;
use Shop\Coupon\Module\Exceptions\Rule\Coupon\CouponExpired;
use Shop\Coupon\Module\Exceptions\Rule\Coupon\CouponLimitHasEnded;
use Shop\Coupon\Module\Exceptions\Rule\Coupon\CouponNotStarted;
use Shop\Discount\Module\Dictionaries\DiscountDictionary;
use Shop\Discount\Module\Entities\Discount;
use Shop\Discount\Module\Enums\DiscountTypeEnum;
use Shop\Discount\Module\Exceptions\Rule\Discount\DiscountExpired;
use Shop\Discount\Module\Exceptions\Rule\Discount\DiscountLimitHasEnded;
use Shop\Discount\Module\Exceptions\Rule\Discount\DiscountNotStarted;
use Shop\Order\Module\Data\Order\Contact\CreateOrderContactData;
use Shop\Order\Module\Data\Order\Contact\UpdateOrderContactData;
use Shop\Order\Module\Data\Order\Invoice\CancelOrderInvoiceData;
use Shop\Order\Module\Data\Order\Invoice\CreateOrderInvoiceData;
use Shop\Order\Module\Data\Order\Invoice\UpdateOrderInvoiceData;
use Shop\Order\Module\Data\OrderCoupon\ApplyOrderCouponData;
use Shop\Order\Module\Data\OrderCoupon\CancelOrderCouponData;
use Shop\Order\Module\Data\OrderDiscount\ApplyOrderDiscountData;
use Shop\Order\Module\Data\OrderDiscount\CancelOrderDiscountData;
use Shop\Order\Module\Data\OrderProduct\AddOrderProductData;
use Shop\Order\Module\Data\OrderProduct\AttachOrderProductData;
use Shop\Order\Module\Data\OrderProduct\CreateOrderProductData;
use Shop\Order\Module\Data\OrderProduct\DeleteOrderBlankProductData;
use Shop\Order\Module\Data\OrderProduct\DeleteOrderProductData;
use Shop\Order\Module\Data\OrderProduct\DeleteOrderProductListData;
use Shop\Order\Module\Dictionaries\OrderContactDictionary;
use Shop\Order\Module\Dictionaries\OrderCouponDictionary;
use Shop\Order\Module\Dictionaries\OrderDictionary;
use Shop\Order\Module\Dictionaries\OrderDiscountDictionary;
use Shop\Order\Module\Dictionaries\OrderProductDictionary;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Entities\OrderContact;
use Shop\Order\Module\Entities\OrderCoupon;
use Shop\Order\Module\Entities\OrderDiscount;
use Shop\Order\Module\Entities\OrderProduct;
use Shop\Order\Module\Enums\OrderStatusEnum;
use Shop\Order\Module\Exceptions\Entity\Order\OrderIsEmpty;
use Shop\Order\Module\Exceptions\Entity\OrderContact\OrderContactNotFound;
use Shop\Order\Module\Exceptions\Entity\OrderCoupon\OrderCouponNotFound;
use Shop\Order\Module\Exceptions\Entity\OrderDiscount\OrderDiscountNotFound;
use Shop\Order\Module\Exceptions\Entity\OrderProduct\OrderProductNotFound;
use Shop\Order\Module\Exceptions\Rule\OrderContact\OrderContactAlreadyExists;
use Shop\Order\Module\Exceptions\Rule\OrderContact\OrderContactDisableChange;
use Shop\Order\Module\Exceptions\Rule\OrderCoupon\OrderCouponAlreadyApplied;
use Shop\Order\Module\Exceptions\Rule\OrderCoupon\OrderCouponDisableChange;
use Shop\Order\Module\Exceptions\Rule\OrderCoupon\OrderCouponMultiNotAllowed;
use Shop\Order\Module\Exceptions\Rule\OrderDiscount\OrderDiscountAlreadyApplied;
use Shop\Order\Module\Exceptions\Rule\OrderDiscount\OrderDiscountDisableChange;
use Shop\Order\Module\Exceptions\Rule\OrderDiscount\OrderDiscountMultiNotAllowed;
use Shop\Order\Module\Exceptions\Rule\OrderInvoice\OrderInvoiceActiveAlreadyExists;
use Shop\Order\Module\Exceptions\Rule\OrderInvoice\OrderInvoiceDisableChange;
use Shop\Order\Module\Exceptions\Rule\OrderProduct\OrderProductDisableChange;
use Shop\Order\Module\Exceptions\Rule\OrderProduct\OrderProductMinimalNotMultipleQuantity;
use Shop\Order\Module\Exceptions\Rule\OrderProduct\OrderProductOutStock;
use Shop\Order\Module\Exceptions\Rule\OrderProduct\OrderProductQuantityIsZero;
use Shop\Order\Module\Exceptions\Rule\OrderProduct\OrderProductRootDisableAddInOrder;
use Shop\Order\Module\Exceptions\Rule\OrderProduct\OrderProductStockLimitHasBeenExceeded;
use Shop\Order\Module\Services\OrderManager;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Enums\ProductStatusEnum;
use Shop\Product\Module\Exceptions\Entity\Product\ProductNotFound;
use Warehouse\Product\Module\Dictionaries\WarehouseProductDictionary;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-shop', 'module-order');

beforeEach(function (): void {
    $this->orderEntity = createOrder();

    $this->orderService = OrderManager::service($this->orderEntity);
});

// ----------------------------

test('successfully receive order', function (): void {
    $fullOrder = $this->orderService->get();

    expect($fullOrder->relationLoaded(OrderDictionary::RELATIONSHIP_ORDER_PRODUCT_LIST))->toBeTrue()
        ->and($fullOrder->relationLoaded(OrderDictionary::RELATIONSHIP_ORDER_COUPON_LIST))->toBeTrue()
        ->and($fullOrder->relationLoaded(OrderDictionary::RELATIONSHIP_ORDER_DISCOUNT_LIST))->toBeTrue()
        ->and($fullOrder->relationLoaded(OrderDictionary::RELATIONSHIP_ORDER_INVOICE_LIST))->toBeTrue();
});

// CONTACT

test('successfully receive contact in order', function (): void {
    $orderContact = createOrderContact($this->orderEntity);

    $findOrderContact = $this->orderService->refresh()->getContact();

    expect($findOrderContact !== null)->toBeTrue()
        ->and($findOrderContact->getKey())->toBe($orderContact->getKey())
        ->and($findOrderContact->phone)->toBe($orderContact->phone)
        ->and($findOrderContact->email)->toBe($orderContact->email)
        ->and($findOrderContact->firstname)->toBe($orderContact->firstname)
        ->and($findOrderContact->lastname)->toBe($orderContact->lastname);
});

test('successfully create order contact', function (): void {
    $data = CreateOrderContactData::from(makeOrderContactData());

    $this->orderService->createContact($data);

    $contact = $this->orderService->getContact();

    expect($contact !== null)->toBeTrue()
        ->and($contact->phone)->toBe($data->phone)
        ->and($contact->email)->toBe($data->email)
        ->and($contact->firstname)->toBe($data->firstname)
        ->and($contact->lastname)->toBe($data->lastname);
});
test('should throw an error when creating a contact to a non-editable order', function (): void {
    $this->orderEntity->forceFill([
        OrderDictionary::FIELD_STATUS => fake()->randomElement(OrderStatusEnum::disableChangeContact()),
    ])->save();

    $this->orderService->createContact(CreateOrderContactData::from(makeOrderContactData()));
})
    ->throws(OrderContactDisableChange::class);
test('should throw an error when creating a already existent contact in order', function (): void {
    createOrderContact($this->orderEntity);

    $data = CreateOrderContactData::from(makeOrderContactData());

    $this->orderService->createContact($data);
})
    ->throws(OrderContactAlreadyExists::class);

test('successfully update order contact', function (): void {
    createOrderContact($this->orderEntity);

    $data = UpdateOrderContactData::from(makeOrderContactData());
    $this->orderService->updateContact($data);

    $contact = $this->orderService->getContact();

    expect($contact !== null)->toBeTrue()
        ->and($contact->phone)->toBe($data->phone)
        ->and($contact->email)->toBe($data->email)
        ->and($contact->firstname)->toBe($data->firstname)
        ->and($contact->lastname)->toBe($data->lastname);
});
test('should throw an error when updating a contact to a non-editable order', function (): void {
    $this->orderEntity->forceFill([
        OrderDictionary::FIELD_STATUS => fake()->randomElement(OrderStatusEnum::disableChangeContact()),
    ])->save();

    $this->orderService->updateContact(UpdateOrderContactData::from(makeOrderContactData()));
})
    ->throws(OrderContactDisableChange::class);
test('should throw an error when updating a non-existent contact in order', function (): void {
    $data = UpdateOrderContactData::from(makeOrderContactData());
    $this->orderService->updateContact($data);
})
    ->throws(OrderContactNotFound::class);

// PRODUCTS

test('successfully receive product list in order', function (): void {
    $blankProductFirst = createOrderBlankProduct($this->orderEntity);
    $blankProductSecond = createOrderBlankProduct($this->orderEntity);

    $products = $this->orderService->refresh()->getProductList();

    /** @var OrderProduct $findBlankProductFirst */
    $findBlankProductFirst = $products->first();
    /** @var OrderProduct $findBlankProductSecond */
    $findBlankProductSecond = $products->last();

    expect($products)->toHaveCount(2)
        ->and($findBlankProductFirst->getKey())->toBe($blankProductFirst->getKey())
        ->and($findBlankProductSecond->getKey())->toBe($blankProductSecond->getKey());
});

test('successfully add a product to order', function (): void {
    [$product] = createActiveProductWithWarehouse();

    $data = AddOrderProductData::from(makeOrderProductData($product, [
        'quantity' => random_int(1, 5),

        'title' => $product->title,
        'annotation' => $product->annotation,

        'price' => $product->price,
        'basePrice' => round($product->price * .5),
        'currency' => $product->currency,
    ]));

    $this->orderService->addProduct($data);

    /** @var OrderProduct $findOrderProduct */
    $findOrderProduct = $this->orderService->getProductList()
        ->firstWhere(ProductDictionary::FIELD_RELATION_ID, $product->getKey());

    expect($findOrderProduct->getProductId())->toBe($product->getKey())
        ->and($findOrderProduct->quantity)->toBe($data->quantity)
        ->and($findOrderProduct->title)->toBe($data->title);
});
test('should throw an error when adding a product to a non-editable order', function (): void {
    $this->orderEntity->forceFill([
        OrderDictionary::FIELD_STATUS => fake()->randomElement(OrderStatusEnum::disableChangeProductList()),
    ])->save();

    $product = createProduct();

    $this->orderService->addProduct(AddOrderProductData::from(makeOrderProductData($product)));
})
    ->throws(OrderProductDisableChange::class);
test('should throw an error when adding a non-existent product in order', function (): void {
    $this->orderService->addProduct(AddOrderProductData::from([
        'productId' => Str::uuid()->toString(),
        ...makeOrderBlankProductData(),
    ]));
})
    ->throws(ProductNotFound::class);
test('should throw an error when adding a product whose has forbidden status in order', function (): void {
    [$product] = createActiveProductWithWarehouse([
        ProductDictionary::FIELD_STATUS => fake()->randomElement(ProductStatusEnum::disableAddInOrder()),
    ]);

    $this->orderService->addProduct(AddOrderProductData::from(makeOrderProductData($product)));
})
    ->throws(OrderProductRootDisableAddInOrder::class);
test('should throw an error when adding a product whose out-of-stock in order', function (): void {
    [$product] = createActiveProductWithWarehouse([WarehouseProductDictionary::FIELD_QUANTITY => 0]);

    $this->orderService->addProduct(AddOrderProductData::from(makeOrderProductData($product)));
})
    ->throws(OrderProductOutStock::class);
test('should throw an error when adding a product whose minimal is not a multiple of a quantity in order', function (): void {
    [$product] = createActiveProductWithWarehouse([ProductDictionary::FIELD_MINIMAL => 5]);

    $this->orderService->addProduct(AddOrderProductData::from(makeOrderProductData($product, [
        OrderProductDictionary::FIELD_QUANTITY => random_int(1, 4),
    ])));

    $this->orderService->addProduct(AddOrderProductData::from(makeOrderProductData($product, [
        OrderProductDictionary::FIELD_QUANTITY => random_int(6, 9),
    ])));
})
    ->throws(OrderProductMinimalNotMultipleQuantity::class);
test('should throw an error when adding a product whose stock limit has been exceeded in order', function (): void {
    [$product] = createActiveProductWithWarehouse([WarehouseProductDictionary::FIELD_QUANTITY => random_int(1, 10)]);

    $this->orderService->addProduct(AddOrderProductData::from(makeOrderProductData($product, [
        OrderProductDictionary::FIELD_QUANTITY => random_int(11, 20),
    ])));
})
    ->throws(OrderProductStockLimitHasBeenExceeded::class);
test('successfully update quantity when adding an existing product in order', function (): void {
    [$product] = createActiveProductWithWarehouse();

    createOrderProduct($this->orderEntity, $product);

    $data = AddOrderProductData::from(makeOrderProductData($product));

    $this->orderService->addProduct($data);

    /** @var OrderProduct $findOrderProduct */
    $findOrderProduct = $this->orderService->getProductList()
        ->firstWhere(ProductDictionary::FIELD_RELATION_ID, $product->getKey());

    expect($findOrderProduct->getProductId())->toBe($product->getKey())
        ->and($findOrderProduct->quantity)->toBe($data->quantity);
});

test('successfully attach a product to order', function (): void {
    [$product] = createActiveProductWithWarehouse();

    $data = AttachOrderProductData::from([
        'productId' => $product->getKey(),
        OrderProductDictionary::FIELD_QUANTITY => random_int(1, 5),
    ]);
    $this->orderService->attachProduct($data);

    /** @var OrderProduct $findOrderProduct */
    $findOrderProduct = $this->orderService->getProductList()
        ->firstWhere(ProductDictionary::FIELD_RELATION_ID, $data->productId);

    expect($findOrderProduct->getProductId())->toBe($data->productId)
        ->and($findOrderProduct->quantity)->toBe($data->quantity);
});
test('should throw an error when attaching a product to a non-editable order', function (): void {
    $this->orderEntity->forceFill([
        OrderDictionary::FIELD_STATUS => fake()->randomElement(OrderStatusEnum::disableChangeProductList()),
    ])->save();

    $this->orderService->attachProduct(AttachOrderProductData::from([
        'productId' => createProduct()->getKey(),
        OrderProductDictionary::FIELD_QUANTITY => random_int(1, 5),
    ]));
})
    ->throws(OrderProductDisableChange::class);
test('should throw an error when attaching a non-existent product in order', function (): void {
    $this->orderService->attachProduct(AttachOrderProductData::from([
        'productId' => Str::uuid()->toString(),
        OrderProductDictionary::FIELD_QUANTITY => random_int(1, 5),
    ]));
})
    ->throws(ProductNotFound::class);
test('should throw an error when attaching a product whose has forbidden status in order', function (): void {
    [$product] = createActiveProductWithWarehouse([
        ProductDictionary::FIELD_STATUS => fake()->randomElement(ProductStatusEnum::disableAddInOrder()),
    ]);
    $this->orderService->attachProduct(AttachOrderProductData::from([
        'productId' => $product->getKey(),
        OrderProductDictionary::FIELD_QUANTITY => random_int(1, 5),
    ]));
})
    ->throws(OrderProductRootDisableAddInOrder::class);
test('should throw an error when attaching a product whose out-of-stock in order', function (): void {
    [$product] = createActiveProductWithWarehouse([OrderProductDictionary::FIELD_QUANTITY => 0]);

    $this->orderService->attachProduct(AttachOrderProductData::from([
        'productId' => $product->getKey(),
        OrderProductDictionary::FIELD_QUANTITY => random_int(1, 5),
    ]));
})
    ->throws(OrderProductOutStock::class);
test('should throw an error when attaching a product whose minimal is not a multiple of a quantity', function (): void {
    [$product] = createActiveProductWithWarehouse([ProductDictionary::FIELD_MINIMAL => 5]);

    $this->orderService->attachProduct(AttachOrderProductData::from([
        'productId' => $product->getKey(),
        OrderProductDictionary::FIELD_QUANTITY => random_int(1, 4),
    ]));

    $this->orderService->attachProduct(AttachOrderProductData::from([
        'productId' => $product->getKey(),
        OrderProductDictionary::FIELD_QUANTITY => random_int(6, 9),
    ]));
})
    ->throws(OrderProductMinimalNotMultipleQuantity::class);
test('should throw an error when attaching a product whose stock limit has been exceeded', function (): void {
    [$product] = createActiveProductWithWarehouse([WarehouseProductDictionary::FIELD_QUANTITY => random_int(1, 10)]);

    $this->orderService->attachProduct(AttachOrderProductData::from([
        'productId' => $product->getKey(),
        OrderProductDictionary::FIELD_QUANTITY => random_int(11, 20),
    ]));
})
    ->throws(OrderProductStockLimitHasBeenExceeded::class);
test('successfully update quantity when attaching an existing product in order', function (): void {
    [$product] = createActiveProductWithWarehouse();

    createOrderProduct($this->orderEntity, $product);

    $data = AttachOrderProductData::from([
        'productId' => $product->getKey(),
        OrderProductDictionary::FIELD_QUANTITY => random_int(2, 8),
    ]);

    $this->orderService->attachProduct($data);

    /** @var OrderProduct $findOrderProduct */
    $findOrderProduct = $this->orderService->getProductList()
        ->firstWhere(ProductDictionary::FIELD_RELATION_ID, $product->getKey());

    expect($findOrderProduct->getProductId())->toBe($product->getKey())
        ->and($findOrderProduct->quantity)->toBe($data->quantity);
});

test('successfully delete product from order', function (): void {
    $product = createProduct();
    createOrderProduct($this->orderEntity, $product);

    $this->orderService->deleteProduct(DeleteOrderProductData::fromEntity($product));

    $findOrderProduct = $this->orderService->getProductList()
        ->firstWhere(ProductDictionary::FIELD_RELATION_ID, $product->getKey());

    expect($findOrderProduct)->toBeNull();
});
test('should throw an error when deleting a product to a non-editable order', function (): void {
    $product = createProduct();
    createOrderProduct($this->orderEntity, $product);
    $this->orderEntity->forceFill([
        OrderDictionary::FIELD_STATUS => fake()->randomElement(OrderStatusEnum::disableChangeProductList()),
    ])->save();

    $this->orderService->deleteProduct(DeleteOrderProductData::fromEntity($product));
})
    ->throws(OrderProductDisableChange::class);
test('should throw an error when deleting a non-existent product in order', function (): void {
    $this->orderService->deleteProduct(DeleteOrderProductData::from(['productId' => Str::uuid()->toString()]));
})
    ->throws(OrderProductNotFound::class);

test('successfully delete product list from order', function (): void {
    $product = createProduct();
    createOrderProduct($this->orderEntity, $product);

    $this->orderService->deleteProductList(DeleteOrderProductListData::fromEntity($product));

    expect($this->orderService->getProductList())->toHaveCount(0);
});
test('should throw an error when deleting a product list to a non-editable order', function (): void {
    $product = createProduct();
    createOrderProduct($this->orderEntity, $product);
    $this->orderEntity->forceFill([
        OrderDictionary::FIELD_STATUS => fake()->randomElement(OrderStatusEnum::disableChangeProductList()),
    ])->save();

    $this->orderService->deleteProductList(DeleteOrderProductListData::fromEntity($product));
})
    ->throws(OrderProductDisableChange::class);

test('successfully add a blank product to order', function (): void {
    $data = CreateOrderProductData::from(makeOrderBlankProductData());

    $this->orderService->addBlankProduct($data);

    /** @var OrderProduct $findOrderProduct */
    $findOrderProduct = $this->orderService->getProductList()
        ->firstWhere(OrderProductDictionary::FIELD_TITLE, $data->title);

    expect($findOrderProduct->title)->toBe($data->title)
        ->and($findOrderProduct->quantity)->toBe($data->quantity);
});
test('should throw an error when adding an blank product to a non-editable order', function (): void {
    $this->orderEntity->forceFill([
        OrderDictionary::FIELD_STATUS => fake()->randomElement(OrderStatusEnum::disableChangeProductList()),
    ])->save();

    $this->orderService->addBlankProduct(CreateOrderProductData::from(makeOrderBlankProductData()));
})
    ->throws(OrderProductDisableChange::class);
test('successfully update quantity when adding an existing blank product in order', function (): void {
    $data = CreateOrderProductData::from(createOrderBlankProduct($this->orderEntity)->toArray());

    $this->orderService->addBlankProduct($data);

    /** @var OrderProduct $findOrderProduct */
    $findOrderProduct = $this->orderService->getProductList()
        ->firstWhere(OrderProductDictionary::FIELD_TITLE, $data->title);

    expect($findOrderProduct->title)->toBe($data->title)
        ->and($findOrderProduct->quantity)->toBe($data->quantity);
});

test('successfully delete blank product from order', function (): void {
    $blankProduct = createOrderBlankProduct($this->orderEntity);

    $this->orderService->deleteBlankProduct(DeleteOrderBlankProductData::fromEntity($blankProduct));

    $findOrderProduct = $this->orderService->getProductList()
        ->firstWhere(OrderProductDictionary::FIELD_ID, $blankProduct->getKey());

    expect($findOrderProduct)->toBeNull();
});
test('should throw an error when deleting an blank product to a non-editable order', function (): void {
    $blankProduct = createOrderBlankProduct($this->orderEntity);
    $this->orderEntity->forceFill([
        OrderDictionary::FIELD_STATUS => fake()->randomElement(OrderStatusEnum::disableChangeProductList()),
    ])->save();

    $this->orderService->deleteBlankProduct(DeleteOrderBlankProductData::fromEntity($blankProduct));
})
    ->throws(OrderProductDisableChange::class);

test('successfully clean product list in order', function (): void {
    createOrderBlankProduct($this->orderEntity);
    createOrderBlankProduct($this->orderEntity);

    $this->orderService->clearProductList();

    $products = $this->orderService->refresh()->getProductList();

    expect($products->isEmpty())->toBeTrue();
});

// -- SYNC

test('should throw an error when synchronizing product list if product quantity zero in order', function (): void {
    [$product] = createActiveProductWithWarehouse();
    createOrderProduct($this->orderEntity, $product, [OrderProductDictionary::FIELD_QUANTITY => 0]);

    $this->orderService->refresh();
})
    ->throws(OrderProductQuantityIsZero::class)
    ->skip('Since the quantity of the product is zero, the product is not displayed in order');
test('should throw an error when synchronizing product list if a non-existent product in order', function (): void {
    [$product] = createActiveProductWithWarehouse();
    createOrderProduct($this->orderEntity, $product);
    $product->delete();

    $this->orderService->refresh();
})
    ->throws(ProductNotFound::class);
test('should throw an error when synchronizing product list if an out-of-stock product is detected in order', function (): void {
    [$product] = createActiveProductWithWarehouse([WarehouseProductDictionary::FIELD_QUANTITY => 0]);
    createOrderProduct($this->orderEntity, $product);

    $this->orderService->refresh();
})
    ->throws(OrderProductOutStock::class);
test('should throw an error when synchronizing product list if product has forbidden status in order', function (): void {
    [$product] = createActiveProductWithWarehouse([
        ProductDictionary::FIELD_STATUS => fake()->randomElement(ProductStatusEnum::disableAddInOrder()),
    ]);
    createOrderProduct($this->orderEntity, $product);

    $this->orderService->refresh();
})
    ->throws(OrderProductRootDisableAddInOrder::class);
test('should throw an error when synchronizing product list if product minimal is not a multiple of a quantity in order', function (): void {
    [$product] = createActiveProductWithWarehouse([ProductDictionary::FIELD_MINIMAL => 5]);
    createOrderProduct($this->orderEntity, $product);

    $this->orderService->refresh();
})
    ->throws(OrderProductMinimalNotMultipleQuantity::class);
test('should throw an error when synchronizing product list if product stock limit has been exceeded in order', function (): void {
    [$product] = createActiveProductWithWarehouse([WarehouseProductDictionary::FIELD_QUANTITY => random_int(1, 10)]);
    createOrderProduct($this->orderEntity, $product, [OrderProductDictionary::FIELD_QUANTITY => random_int(11, 20)]);

    $this->orderService->refresh();
})
    ->throws(OrderProductStockLimitHasBeenExceeded::class);

// COUPONS

test('successfully receive coupon list in order', function (): void {
    createOrderBlankProduct($this->orderEntity);

    $couponFirst = createCoupon();
    createOrderCoupon($this->orderEntity, $couponFirst);

    $couponSecond = createCoupon();
    createOrderCoupon($this->orderEntity, $couponSecond);

    $coupons = $this->orderService->refresh()->getCouponList();

    /** @var OrderCoupon $findCouponFirst */
    $findCouponFirst = $coupons
        ->firstWhere(static fn (OrderCoupon $coupon) => $coupon->getCouponId() === $couponFirst->getKey());
    /** @var OrderCoupon $findCouponSecond */
    $findCouponSecond = $coupons
        ->firstWhere(static fn (OrderCoupon $coupon) => $coupon->getCouponId() === $couponSecond->getKey());

    expect($coupons)->toHaveCount(2)
        ->and($findCouponFirst->getCouponId())->toBe($couponFirst->getKey())
        ->and($findCouponSecond->getCouponId())->toBe($couponSecond->getKey());
});

test('successfully apply a coupon to order', function (): void {
    createOrderBlankProduct($this->orderEntity);
    $coupon = createCoupon();

    $this->orderService->refresh()->applyCoupon(ApplyOrderCouponData::fromEntity($coupon));

    /** @var OrderCoupon $findOrderCoupon */
    $findOrderCoupon = $this->orderService->getCouponList()
        ->firstWhere(CouponDictionary::FIELD_RELATION_ID, $coupon->getKey());

    expect($findOrderCoupon->getCouponId())->toBe($coupon->getKey());
});
test('should throw an error when applying a coupon to an empty order', function (): void {
    $this->orderService->applyCoupon(ApplyOrderCouponData::fromEntity(createCoupon()));
})
    ->throws(OrderIsEmpty::class);
test('should throw an error when applying a coupon to a non-editable order', function (): void {
    createOrderBlankProduct($this->orderEntity);
    $this->orderEntity->forceFill([
        OrderDictionary::FIELD_STATUS => fake()->randomElement(OrderStatusEnum::disableChangeDiscountList()),
    ])->save();

    $this->orderService->refresh()->applyCoupon(ApplyOrderCouponData::fromEntity(createCoupon()));
})
    ->throws(OrderCouponDisableChange::class);
test('should throw an error when applying an already applied coupon in order', function (): void {
    createOrderBlankProduct($this->orderEntity);
    $coupon = createCoupon();
    createOrderCoupon($this->orderEntity, $coupon);

    $this->orderService->refresh()->applyCoupon(ApplyOrderCouponData::fromEntity($coupon));
})
    ->throws(OrderCouponAlreadyApplied::class);
test('should throw an error when applying multiple single-use coupons in order', function (): void {
    createOrderBlankProduct($this->orderEntity);
    $couponFirst = createCoupon();
    createOrderCoupon($this->orderEntity, $couponFirst);
    $couponSecond = createCoupon([CouponDictionary::FIELD_IS_MULTI => false]);

    $this->orderService->refresh()->applyCoupon(ApplyOrderCouponData::fromEntity($couponSecond));
})
    ->throws(OrderCouponMultiNotAllowed::class);
test('should throw an error when applying a coupon if it limit has ended in order', function (): void {
    createOrderBlankProduct($this->orderEntity);

    $coupon = createCoupon();
    $coupon->update([CouponDictionary::FIELD_LIMIT => 0]);

    $this->orderService->refresh()->applyCoupon(ApplyOrderCouponData::fromEntity($coupon));
})
    ->throws(CouponLimitHasEnded::class);
test('should throw an error when applying a coupon if it did not started in order', function (): void {
    createOrderBlankProduct($this->orderEntity);

    $coupon = createCoupon();
    $coupon->update([CouponDictionary::FIELD_START_AT => now()->addDays(5)]);

    $this->orderService->refresh()->applyCoupon(ApplyOrderCouponData::fromEntity($coupon));
})
    ->throws(CouponNotStarted::class);
test('should throw an error when applying a coupon if it expired in order', function (): void {
    createOrderBlankProduct($this->orderEntity);

    $coupon = createCoupon();
    $coupon->update([CouponDictionary::FIELD_END_AT => now()->subDays(5)]);

    $this->orderService->refresh()->applyCoupon(ApplyOrderCouponData::fromEntity($coupon));
})
    ->throws(CouponExpired::class);
test('should handle applying a coupon with specific conditions correctly in order', function (): void {
    // ...
})
    ->skip('Not implemented yet');

test('successfully cancel a coupon in order', function (): void {
    createOrderBlankProduct($this->orderEntity);
    $coupon = createCoupon();
    createOrderCoupon($this->orderEntity, $coupon);

    $this->orderService->refresh()->cancelCoupon(CancelOrderCouponData::fromEntity($coupon));

    $coupons = $this->orderService->getCouponList();

    expect($coupons)->toHaveCount(0);
});
test('should throw an error when trying to cancel a coupon to a non-editable order', function (): void {
    createOrderBlankProduct($this->orderEntity);
    $this->orderEntity->forceFill([
        OrderDictionary::FIELD_STATUS => fake()->randomElement(OrderStatusEnum::disableChangeDiscountList()),
    ])->save();

    $this->orderService->refresh()->applyCoupon(ApplyOrderCouponData::fromEntity(createCoupon()));
})
    ->throws(OrderCouponDisableChange::class);
test('should throw an error when trying to cancel a coupon that was not applied in order', function (): void {
    createOrderBlankProduct($this->orderEntity);

    $this->orderService->refresh()->cancelCoupon(CancelOrderCouponData::fromEntity(createCoupon()));
})
    ->throws(OrderCouponNotFound::class);

test('successfully clean coupon list in order', function (): void {
    createOrderBlankProduct($this->orderEntity);

    $couponFirst = createCoupon();
    createOrderCoupon($this->orderEntity, $couponFirst);

    $couponSecond = createCoupon();
    createOrderCoupon($this->orderEntity, $couponSecond);

    $this->orderService->refresh()->clearCouponList();

    $coupons = $this->orderService->getCouponList();

    expect($coupons->isEmpty())->toBeTrue();
});

// -- SYNC

test('successfully clean coupon list if order is empty', function (): void {
    createOrderCoupon($this->orderEntity, createCoupon());
    createOrderCoupon($this->orderEntity, createCoupon());

    $coupons = $this->orderService->refresh()->getCouponList();

    expect($coupons)->toHaveCount(0);
});
test('should throw an error when synchronizing coupon list if multiple single-use coupons are applied in order', function (): void {
    // ...
})
    ->throws(OrderCouponMultiNotAllowed::class)
    ->skip('Not implemented yet');
test('should throw an error when synchronizing coupon list if coupon limit has ended in order', function (): void {
    createOrderBlankProduct($this->orderEntity);

    $coupon = createCoupon();
    $coupon->update([CouponDictionary::FIELD_LIMIT => 0]);
    createOrderCoupon($this->orderEntity, $coupon);

    $this->orderService->refresh();
})
    ->throws(CouponLimitHasEnded::class);
test('should throw an error when synchronizing coupon list if coupon has not started yet in order', function (): void {
    createOrderBlankProduct($this->orderEntity);

    $coupon = createCoupon();
    $coupon->update([CouponDictionary::FIELD_START_AT => now()->addDays(5)]);
    createOrderCoupon($this->orderEntity, $coupon);

    $this->orderService->refresh();
})
    ->throws(CouponNotStarted::class);
test('should throw an error when synchronizing coupon list if coupon has expired in order', function (): void {
    createOrderBlankProduct($this->orderEntity);

    $coupon = createCoupon();
    $coupon->update([CouponDictionary::FIELD_END_AT => now()->subDays(5)]);
    createOrderCoupon($this->orderEntity, $coupon);

    $this->orderService->refresh();
})
    ->throws(CouponExpired::class);
test('should correctly handle synchronizing coupon list with specific conditions in order', function (): void {
    // ...
})
    ->skip('Not implemented yet');

// DISCOUNTS

test('successfully receive discount list in order', function (): void {
    createOrderBlankProduct($this->orderEntity);

    $discountFirst = createDiscount();
    createOrderDiscount($this->orderEntity, $discountFirst);

    $discountSecond = createDiscount();
    createOrderDiscount($this->orderEntity, $discountSecond);

    $discounts = $this->orderService->refresh()->getDiscountList();

    /** @var OrderDiscount $findDiscountFirst */
    $findDiscountFirst = $discounts
        ->firstWhere(static fn (OrderDiscount $discount) => $discount->getDiscountId() === $discountFirst->getKey());
    /** @var OrderDiscount $findDiscountSecond */
    $findDiscountSecond = $discounts
        ->firstWhere(static fn (OrderDiscount $discount) => $discount->getDiscountId() === $discountSecond->getKey());

    expect($discounts)->toHaveCount(2)
        ->and($findDiscountFirst->getDiscountId())->toBe($discountFirst->getKey())
        ->and($findDiscountSecond->getDiscountId())->toBe($discountSecond->getKey());
});

test('successfully apply a discount to order', function (): void {
    createOrderBlankProduct($this->orderEntity);
    $discount = createDiscount();

    $this->orderService->refresh()->applyDiscount(ApplyOrderDiscountData::fromEntity($discount));

    /** @var OrderDiscount $findOrderDiscount */
    $findOrderDiscount = $this->orderService->getDiscountList()
        ->firstWhere(DiscountDictionary::FIELD_RELATION_ID, $discount->getKey());

    expect($findOrderDiscount->getDiscountId())->toBe($discount->getKey());
});
test('should throw an error when applying a discount to an empty order', function (): void {
    $this->orderService->applyDiscount(ApplyOrderDiscountData::fromEntity(createDiscount()));
})
    ->throws(OrderIsEmpty::class);
test('should throw an error when applying a discount to a non-editable order', function (): void {
    createOrderBlankProduct($this->orderEntity);
    $this->orderEntity->forceFill([
        OrderDictionary::FIELD_STATUS => fake()->randomElement(OrderStatusEnum::disableChangeDiscountList()),
    ])->save();

    $this->orderService->refresh()->applyDiscount(ApplyOrderDiscountData::fromEntity(createDiscount()));
})
    ->throws(OrderDiscountDisableChange::class);
test('should throw an error when applying an already applied discount in order', function (): void {
    createOrderBlankProduct($this->orderEntity);
    $discount = createDiscount([DiscountDictionary::FIELD_IS_MULTI => true]);
    createOrderDiscount($this->orderEntity, $discount);

    $this->orderService->refresh()->applyDiscount(ApplyOrderDiscountData::fromEntity($discount));
})
    ->throws(OrderDiscountAlreadyApplied::class);
test('should throw an error when applying multiple single-use discounts in order', function (): void {
    createOrderBlankProduct($this->orderEntity);
    $discountFirst = createDiscount();
    createOrderDiscount($this->orderEntity, $discountFirst);
    $discountSecond = createDiscount([DiscountDictionary::FIELD_IS_MULTI => false]);

    $this->orderService->refresh()->applyDiscount(ApplyOrderDiscountData::fromEntity($discountSecond));
})
    ->throws(OrderDiscountMultiNotAllowed::class);
test('should throw an error when applying a discount if it limit has ended in order', function (): void {
    createOrderBlankProduct($this->orderEntity);

    $discount = createDiscount();
    $discount->update([DiscountDictionary::FIELD_LIMIT => 0]);

    $this->orderService->refresh()->applyDiscount(ApplyOrderDiscountData::fromEntity($discount));
})
    ->throws(DiscountLimitHasEnded::class);
test('should throw an error when applying a discount if it did not started in order', function (): void {
    createOrderBlankProduct($this->orderEntity);

    $discount = createDiscount();
    $discount->update([DiscountDictionary::FIELD_START_AT => now()->addDays(5)]);

    $this->orderService->refresh()->applyDiscount(ApplyOrderDiscountData::fromEntity($discount));
})
    ->throws(DiscountNotStarted::class);
test('should throw an error when applying a discount if it expired in order', function (): void {
    createOrderBlankProduct($this->orderEntity);

    $discount = createDiscount();
    $discount->update([DiscountDictionary::FIELD_END_AT => now()->subDays(5)]);

    $this->orderService->refresh()->applyDiscount(ApplyOrderDiscountData::fromEntity($discount));
})
    ->throws(DiscountExpired::class);
test('should handle applying a discount with specific conditions correctly in order', function (): void {
    // ...
})
    ->skip('Not implemented yet');

test('successfully cancel a discount in order', function (): void {
    createOrderBlankProduct($this->orderEntity);

    $discount = createDiscount();
    createOrderDiscount($this->orderEntity, $discount);

    $this->orderService->refresh()->cancelDiscount(CancelOrderDiscountData::fromEntity($discount));

    $discounts = $this->orderService->getDiscountList();

    expect($discounts)->toHaveCount(0);
});
test('should throw an error when trying to cancel discount to a non-editable order', function (): void {
    createOrderBlankProduct($this->orderEntity);

    $discount = createDiscount();
    createOrderDiscount($this->orderEntity, $discount);

    $this->orderEntity->forceFill([
        OrderDictionary::FIELD_STATUS => fake()->randomElement(OrderStatusEnum::disableChangeDiscountList()),
    ])->save();

    $this->orderService->refresh()->cancelDiscount(CancelOrderDiscountData::fromEntity($discount));
})
    ->throws(OrderDiscountDisableChange::class);
test('should throw an error when trying to cancel a discount that was not applied in order', function (): void {
    createOrderBlankProduct($this->orderEntity);

    $this->orderService->refresh()->cancelDiscount(CancelOrderDiscountData::fromEntity(createDiscount()));
})
    ->throws(OrderDiscountNotFound::class);

test('successfully clean discount list in order', function (): void {
    createOrderBlankProduct($this->orderEntity);

    $discountFirst = createDiscount();
    createOrderDiscount($this->orderEntity, $discountFirst);

    $discountSecond = createDiscount();
    createOrderDiscount($this->orderEntity, $discountSecond);

    $this->orderService->refresh()->clearDiscountList();

    $discounts = $this->orderService->refresh()->getDiscountList();

    expect($discounts->isEmpty())->toBeTrue();
});

// -- SYNC

test('successfully clean discount list if order is empty', function (): void {
    createOrderDiscount($this->orderEntity, createDiscount());
    createOrderDiscount($this->orderEntity, createDiscount());

    $discounts = $this->orderService->refresh()->getDiscountList();

    expect($discounts)->toHaveCount(0);
});
test('should throw an error when synchronizing discount list if multiple single-use discounts are applied in order', function (): void {
    // ...
})
    ->throws(OrderDiscountMultiNotAllowed::class)
    ->skip('Not implemented yet');
test('should throw an error when synchronizing discount list if discount limit has ended in order', function (): void {
    createOrderBlankProduct($this->orderEntity);

    $discount = createDiscount();
    $discount->update([DiscountDictionary::FIELD_LIMIT => 0]);
    createOrderDiscount($this->orderEntity, $discount);

    $this->orderService->refresh();
})
    ->throws(DiscountLimitHasEnded::class);
test('should throw an error when synchronizing discount list if discount has not started yet in order', function (): void {
    createOrderBlankProduct($this->orderEntity);

    $discount = createDiscount();
    $discount->update([DiscountDictionary::FIELD_START_AT => now()->addDays(5)]);
    createOrderDiscount($this->orderEntity, $discount);

    $this->orderService->refresh();
})
    ->throws(DiscountNotStarted::class);
test('should throw an error when synchronizing discount list if discount has expired in order', function (): void {
    createOrderBlankProduct($this->orderEntity);

    $discount = createDiscount();
    $discount->update([DiscountDictionary::FIELD_END_AT => now()->subDays(5)]);
    createOrderDiscount($this->orderEntity, $discount);

    $this->orderService->refresh();
})
    ->throws(DiscountExpired::class);
test('should correctly handle synchronizing discount list with specific conditions in order', function (): void {
    // ...
})
    ->skip('Not implemented yet');

// INVOICES

test('successfully receive invoice list in order', function (): void {
    $orderInvoice = createOrderInvoice($this->orderEntity);

    $invoices = $this->orderService->refresh()->getInvoiceList();

    /** @var Invoice $findOrderInvoice */
    $findOrderInvoice = $invoices->first();

    expect($invoices)->toHaveCount(1)
        ->and($findOrderInvoice->getKey())->toBe($orderInvoice->getKey())
        ->and($findOrderInvoice->type)->toBe($orderInvoice->type);
});

test('successfully create invoice in order', function (): void {
    $data = CreateOrderInvoiceData::from(makeOrderInvoiceData());

    $this->orderService->createInvoice($data);

    $invoices = $this->orderService->getInvoiceList();

    /** @var Invoice $findInvoice */
    $findInvoice = $invoices->first();

    expect($invoices)->toHaveCount(1)
        ->and($findInvoice->type)->toBe($data->type)
        ->and($findInvoice->title)->toBe($data->title);
});
test('should throw an error when creating invoice to a non-editable order', function (): void {
    $this->orderEntity->forceFill([
        OrderDictionary::FIELD_STATUS => fake()->randomElement(OrderStatusEnum::disableChangeInvoiceList()),
    ])->save();

    $data = CreateOrderInvoiceData::from(makeOrderInvoiceData());
    $this->orderService->createInvoice($data);
})
    ->throws(OrderInvoiceDisableChange::class);
test('should throw an error when creating a already existent active invoice in order', function (): void {
    createOrderInvoice($this->orderEntity);

    $data = CreateOrderInvoiceData::from(makeOrderInvoiceData());
    $this->orderService->createInvoice($data);
})
    ->throws(OrderInvoiceActiveAlreadyExists::class);

test('successfully update invoice in order', function (): void {
    $data = UpdateOrderInvoiceData::from([
        ...makeOrderInvoiceData(),
        'invoiceId' => createOrderInvoice($this->orderEntity)->getKey(),
    ]);

    $this->orderService->updateInvoice($data);

    $invoices = $this->orderService->getInvoiceList();

    /** @var Invoice $findInvoice */
    $findInvoice = $invoices->first();

    expect($invoices)->toHaveCount(1)
        ->and($findInvoice->type)->toBe($data->type)
        ->and($findInvoice->title)->toBe($data->title);
});
test('should throw an error when updating invoice to a non-editable order', function (): void {
    $this->orderEntity->forceFill([
        OrderDictionary::FIELD_STATUS => fake()->randomElement(OrderStatusEnum::disableChangeInvoiceList()),
    ])->save();

    $data = UpdateOrderInvoiceData::from([
        ...makeOrderInvoiceData(),
        'invoiceId' => createOrderInvoice($this->orderEntity)->getKey(),
    ]);
    $this->orderService->updateInvoice($data);
})
    ->throws(OrderInvoiceDisableChange::class);
test('should throw an error when updating a no active invoice in order', function (): void {
    $orderInvoice = createOrderInvoice($this->orderEntity);
    $orderInvoice->forceFill([InvoiceDictionary::FIELD_STATUS => InvoiceStatusEnum::PAID])->save();

    $data = UpdateOrderInvoiceData::from([
        ...makeOrderInvoiceData(),
        'invoiceId' => $orderInvoice->getKey(),
    ]);

    $this->orderService->updateInvoice($data);
})
    ->throws(InvoiceDisableChange::class);

test('successfully cancel a invoice in order', function (): void {
    $invoice = createOrderInvoice($this->orderEntity);

    $this->orderService->cancelInvoice(CancelOrderInvoiceData::fromEntity($invoice));

    $invoices = $this->orderService->getInvoiceList();

    expect($invoices)->toHaveCount(0);
});
test('should throw an error when canceling a invoice to a non-editable order', function (): void {
    $this->orderEntity->forceFill([
        OrderDictionary::FIELD_STATUS => fake()->randomElement(OrderStatusEnum::disableChangeInvoiceList()),
    ])->save();

    $invoice = createOrderInvoice($this->orderEntity);

    $this->orderService->cancelInvoice(CancelOrderInvoiceData::fromEntity($invoice));
})
    ->throws(OrderInvoiceDisableChange::class);
test('should throw an error when canceling a invoice status not available in order', function (): void {
    $invoice = createOrderInvoice($this->orderEntity);
    $invoice->forceFill([InvoiceDictionary::FIELD_STATUS => InvoiceStatusEnum::PAID])->save();

    $this->orderService->cancelInvoice(CancelOrderInvoiceData::fromEntity($invoice));
})
    ->throws(InvoiceCannotBeDeleted::class);

test('successfully clean invoice list in order', function (): void {
    createOrderinvoice($this->orderEntity);
    createOrderinvoice($this->orderEntity);

    $this->orderService->clearInvoiceList();

    $invoices = $this->orderService->refresh()->getInvoiceList();
    /** @var Invoice $invoice */
    $invoice = $invoices->first();

    expect($invoices->count() === 1)->toBeTrue()
        ->and($invoice->itemList->isEmpty())->toBeTrue();
});

// -- SYNC

test('successfully receive one invoice if order is empty', function (): void {
    createOrderInvoice($this->orderEntity);
    createOrderInvoice($this->orderEntity);

    $coupons = $this->orderService->refresh()->getInvoiceList();

    /** @var Invoice $findOrderInvoice */
    $findOrderInvoice = $coupons->first();

    expect($coupons)->toHaveCount(1)
        ->and($findOrderInvoice->amount)->toBe(0);
});
test('successfully change invoice if attach new item in order', function (): void {
    $totalAmounts = 0;

    createOrderInvoice($this->orderEntity);
    [$productFirst] = createActiveProductWithWarehouse();
    $orderProductFirst = createOrderProduct($this->orderEntity, $productFirst);

    $this->orderService->refresh();

    $totalAmounts += $orderProductFirst->amount;
    $orderAmounts = $this->orderService->get()->amounts;

    $invoices = $this->orderService->getInvoiceList();
    /** @var Invoice $invoice */
    $invoice = $invoices->first();

    expect($orderAmounts->total)->toBe($invoice->amount)
        ->and($invoices)->toHaveCount(1)
        ->and($invoice->itemList)->toHaveCount(1)
        ->and($invoice->amount)->toBe($totalAmounts);

    // ---

    [$productSecond] = createActiveProductWithWarehouse();
    $this->orderService->attachProduct(AttachOrderProductData::from([
        'productId' => $productSecond->getKey(),
        OrderProductDictionary::FIELD_QUANTITY => random_int(1, 5),
    ]));

    /** @var OrderProduct $findOrderProductSecond */
    $findOrderProductSecond = $this->orderService->getProductList()
        ->firstWhere(static fn (OrderProduct $orderProduct) => $orderProduct->getProductId() === $productSecond->getKey());

    $totalAmounts += $findOrderProductSecond->amount;
    $orderAmounts = $this->orderService->get()->amounts;

    $invoices = $this->orderService->getInvoiceList();
    /** @var Invoice $invoice */
    $invoice = $invoices->first();

    expect($orderAmounts->total)->toBe($invoice->amount)
        ->and($invoices)->toHaveCount(1)
        ->and($invoice->itemList)->toHaveCount(2)
        ->and($invoice->amount)->toBe($totalAmounts);

    // ---

    $data = CreateOrderProductData::from(makeOrderBlankProductData());
    $this->orderService->addBlankProduct($data);

    /** @var OrderProduct $findOrderProductSecond */
    $findOrderProductThird = $this->orderService->getProductList()
        ->firstWhere(OrderProductDictionary::FIELD_TITLE, $data->title);

    $totalAmounts += $findOrderProductThird->amount;
    $orderAmounts = $this->orderService->get()->amounts;

    $invoices = $this->orderService->getInvoiceList();
    /** @var Invoice $invoice */
    $invoice = $invoices->first();

    expect($orderAmounts->total)->toBe($invoice->amount)
        ->and($invoices)->toHaveCount(1)
        ->and($invoice->itemList)->toHaveCount(3)
        ->and($invoice->amount)->toBe($totalAmounts);
});

// ----------------------------

/** @return array<Order, object<Collection<Product>, Collection<Coupon>, Collection<Discount>>> */
function createFullOrder(
    int $productCount = 2,
    int $couponCount = 1,
    int $discountCount = 1,
): array {
    $order = createOrder();

    $source = (object) [
        'productList' => collect(),
        'couponList' => collect(),
        'discountList' => collect(),
    ];

    for ($i = 0; $i < $productCount; ++$i) {
        $product = createProduct();

        $source->productList->add($product);
        createOrderProduct($order, $product);
    }

    for ($i = 0; $i < $couponCount; ++$i) {
        $coupon = createCoupon();

        $source->couponList->add($coupon);
        createOrderCoupon($order, $coupon);
    }

    for ($i = 0; $i < $discountCount; ++$i) {
        $discount = createDiscount();

        $source->discountList->add($discount);
        createOrderDiscount($order, $discount);
    }

    return [$order, $source];
}

function makeOrderData(array $attributes = []): array
{
    return [
        'basketId' => Arr::get($attributes, 'basketId'),
        'contact' => makeOrderContactData(Arr::get($attributes, 'contact', [])),
        'invoice' => makeOrderInvoiceData(Arr::get($attributes, 'invoice', [])),
    ];
}

function createOrder(array $attributes = []): Order
{
    return Order::factory()->create($attributes)->fresh();
}

function makeOrderContactData(array $attributes = []): array
{
    return [
        OrderContactDictionary::FIELD_PHONE => Arr::get($attributes, OrderContactDictionary::FIELD_PHONE, fake()->phoneNumber),
        OrderContactDictionary::FIELD_EMAIL => Arr::get($attributes, OrderContactDictionary::FIELD_EMAIL, fake()->email),
        OrderContactDictionary::FIELD_FIRSTNAME => Arr::get($attributes, OrderContactDictionary::FIELD_FIRSTNAME, fake()->name),
        OrderContactDictionary::FIELD_LASTNAME => Arr::get($attributes, OrderContactDictionary::FIELD_LASTNAME, fake()->lastName),
    ];
}
function createOrderContact(Order $order, array $attributes = []): OrderContact
{
    return $order->contact()->create(makeOrderContactData($attributes));
}

function makeOrderInvoiceData(array $attributes = []): array
{
    return [
        InvoiceDictionary::FIELD_TYPE => Arr::get(
            $attributes,
            InvoiceDictionary::FIELD_TYPE,
            fake()->randomElement(InvoiceTypeEnum::cases())
        ),
        InvoiceDictionary::FIELD_TITLE => Arr::get($attributes, InvoiceDictionary::FIELD_TITLE, fake()->sentence),
    ];
}
function createOrderInvoice(Order $order, array $attributes = []): Invoice
{
    return $order->invoiceList()->create(makeOrderInvoiceData($attributes));
}

function makeOrderBlankProductData(array $attributes = []): array
{
    $price = Arr::get($attributes, OrderProductDictionary::FIELD_PRICE, random_int(1, 1000));

    return array_filter([
        OrderProductDictionary::FIELD_TITLE => Arr::get(
            $attributes,
            OrderProductDictionary::FIELD_TITLE,
            fake()->sentence
        ),
        OrderProductDictionary::FIELD_ANNOTATION => Arr::get(
            $attributes,
            OrderProductDictionary::FIELD_ANNOTATION,
            fake()->text
        ),

        OrderProductDictionary::FIELD_PRICE => $price,
        OrderProductDictionary::FIELD_CURRENCY => Arr::get($attributes, OrderProductDictionary::FIELD_CURRENCY),
        'basePrice' => Arr::get($attributes, 'basePrice', round($price * .5)),

        OrderProductDictionary::FIELD_QUANTITY => Arr::get($attributes, OrderProductDictionary::FIELD_QUANTITY, 1),
    ]);
}
function createOrderBlankProduct(Order $order, array $attributes = []): OrderProduct
{
    return $order->productList()->create(makeOrderBlankProductData($attributes));
}

function makeOrderProductData(Product $product, array $attributes = []): array
{
    return [
        'productId' => $product->getKey(),
        ...makeOrderBlankProductData($attributes),
    ];
}
function createOrderProduct(Order $order, Product $product, array $attributes = []): OrderProduct
{
    $attributes = makeOrderProductData($product, $attributes);
    $attributes = [
        ...$attributes,
        ProductDictionary::FIELD_RELATION_ID => $attributes['productId'] ?? null,
    ];

    $orderProduct = $order->productList()->create($attributes);

    if ($invoice = $order->invoiceList()->first()) {
        $invoice->itemList()->create([
            ProductDictionary::FIELD_RELATION_ID => $product->getKey(),

            InvoiceItemDictionary::FIELD_TITLE => $orderProduct->title,
            InvoiceItemDictionary::FIELD_PRICE => $orderProduct->price,
            InvoiceItemDictionary::FIELD_DISCOUNT => $orderProduct->quantity,
        ]);
    }

    return $orderProduct;
}

function makeOrderCouponData(Coupon $coupon, array $attributes = []): array
{
    return [
        CouponDictionary::FIELD_RELATION_ID => $coupon->getKey(),

        OrderCouponDictionary::FIELD_TITLE => Arr::get(
            $attributes,
            OrderCouponDictionary::FIELD_TITLE,
            $coupon->title
        ),
        OrderCouponDictionary::FIELD_APPLIED_VALUE => Arr::get(
            $attributes,
            OrderCouponDictionary::FIELD_APPLIED_VALUE,
            $coupon->value
        ),
    ];
}
function createOrderCoupon(Order $order, Coupon $coupon, array $attributes = []): OrderCoupon
{
    if ($coupon->type === CouponTypeEnum::FIXED_AMOUNT) {
        $attributes[OrderCouponDictionary::FIELD_APPLIED_VALUE] = $coupon->value;
    } elseif ($coupon->type === CouponTypeEnum::PERCENTAGE) {
        ! $order->relationLoaded(OrderCouponDictionary::RELATIONSHIP_PRODUCT_LIST) &&
        $order->load(OrderCouponDictionary::RELATIONSHIP_PRODUCT_LIST);

        $sum = $order->productList->sum(static fn (OrderProduct $orderProduct) => $orderProduct->amount);
        $attributes[OrderCouponDictionary::FIELD_APPLIED_VALUE] = round($sum * ($coupon->value / 100));
    }

    return $order->couponList()->create(makeOrderCouponData($coupon, $attributes));
}

function makeOrderDiscountData(Discount $discount, array $attributes = []): array
{
    return [
        DiscountDictionary::FIELD_RELATION_ID => $discount->getKey(),

        OrderDiscountDictionary::FIELD_TITLE => Arr::get(
            $attributes,
            OrderDiscountDictionary::FIELD_TITLE,
            $discount->title
        ),
        OrderDiscountDictionary::FIELD_APPLIED_VALUE => Arr::get(
            $attributes,
            OrderDiscountDictionary::FIELD_APPLIED_VALUE,
            random_int(1, 100)
        ),
    ];
}
function createOrderDiscount(Order $order, Discount $discount, array $attributes = []): OrderDiscount
{
    if ($discount->type === DiscountTypeEnum::FIXED_AMOUNT) {
        $attributes[OrderDiscountDictionary::FIELD_APPLIED_VALUE] = $discount->value;
    } elseif ($discount->type === DiscountTypeEnum::PERCENTAGE) {
        ! $order->relationLoaded(OrderDiscountDictionary::RELATIONSHIP_PRODUCT_LIST) &&
        $order->load(OrderDiscountDictionary::RELATIONSHIP_PRODUCT_LIST);

        $sum = $order->productList->sum(static fn (OrderProduct $orderProduct) => $orderProduct->amount);
        $attributes[OrderDiscountDictionary::FIELD_APPLIED_VALUE] = round($sum * ($discount->value / 100));
    }

    return $order->discountList()->create(makeOrderDiscountData($discount, $attributes));
}

function createActiveProductWithWarehouse(array $attributes = []): array
{
    $status = Arr::get($attributes, ProductDictionary::FIELD_STATUS, ProductStatusEnum::ONLINE);
    $quantity = Arr::get($attributes, WarehouseProductDictionary::FIELD_QUANTITY);
    unset(
        $attributes[WarehouseProductDictionary::FIELD_QUANTITY],
        $attributes[ProductDictionary::FIELD_STATUS]
    );

    $product = createProduct($attributes);
    $product->forceFill([ProductDictionary::FIELD_STATUS => $status])->save();

    $warehouseProduct = createWarehouseProduct([
        ProductDictionary::FIELD_RELATION_ID => $product->getKey(),

        WarehouseProductDictionary::FIELD_TITLE => $product->title,
        WarehouseProductDictionary::FIELD_PRICE => $product->price,
        WarehouseProductDictionary::FIELD_CURRENCY => $product->currency,
        WarehouseProductDictionary::FIELD_QUANTITY => ($quantity ?? ($product->minimal * 10)),
    ]);

    return [$product, $warehouseProduct];
}
