<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use Shop\Basket\Module\Data\BasketCoupon\ApplyBasketCouponData;
use Shop\Basket\Module\Data\BasketCoupon\CancelBasketCouponData;
use Shop\Basket\Module\Data\BasketDiscount\ApplyBasketDiscountData;
use Shop\Basket\Module\Data\BasketDiscount\CancelBasketDiscountData;
use Shop\Basket\Module\Data\BasketProduct\AddBasketProductData;
use Shop\Basket\Module\Data\BasketProduct\AttachBasketProductData;
use Shop\Basket\Module\Data\BasketProduct\CreateBasketProductData;
use Shop\Basket\Module\Data\BasketProduct\DeleteBasketBlankProductData;
use Shop\Basket\Module\Data\BasketProduct\DeleteBasketProductData;
use Shop\Basket\Module\Data\BasketProduct\DeleteBasketProductListData;
use Shop\Basket\Module\Dictionaries\BasketCouponDictionary;
use Shop\Basket\Module\Dictionaries\BasketDictionary;
use Shop\Basket\Module\Dictionaries\BasketDiscountDictionary;
use Shop\Basket\Module\Dictionaries\BasketProductDictionary;
use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Entities\BasketCoupon;
use Shop\Basket\Module\Entities\BasketDiscount;
use Shop\Basket\Module\Entities\BasketProduct;
use Shop\Basket\Module\Exceptions\Entity\BasketCoupon\BasketCouponNotFound;
use Shop\Basket\Module\Exceptions\Entity\BasketDiscount\BasketDiscountNotFound;
use Shop\Basket\Module\Exceptions\Entity\BasketProduct\BasketProductNotFound;
use Shop\Basket\Module\Exceptions\Rule\Basket\BasketDisableChange;
use Shop\Basket\Module\Exceptions\Rule\Basket\BasketIsEmpty;
use Shop\Basket\Module\Exceptions\Rule\BasketCoupon\BasketCouponAlreadyApplied;
use Shop\Basket\Module\Exceptions\Rule\BasketCoupon\BasketCouponMultiNotAllowed;
use Shop\Basket\Module\Exceptions\Rule\BasketDiscount\BasketDiscountAlreadyApplied;
use Shop\Basket\Module\Exceptions\Rule\BasketDiscount\BasketDiscountMultiNotAllowed;
use Shop\Basket\Module\Exceptions\Rule\BasketProduct\BasketProductMinimalNotMultipleQuantity;
use Shop\Basket\Module\Exceptions\Rule\BasketProduct\BasketProductOutStock;
use Shop\Basket\Module\Exceptions\Rule\BasketProduct\BasketProductRootDisableAddInBasket;
use Shop\Basket\Module\Exceptions\Rule\BasketProduct\BasketProductStockLimitHasBeenExceeded;
use Shop\Basket\Module\Services\BasketManager;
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
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Enums\ProductStatusEnum;
use Shop\Product\Module\Exceptions\Entity\Product\ProductNotFound;
use Warehouse\Product\Module\Dictionaries\WarehouseProductDictionary;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-shop', 'module-basket');

beforeEach(function (): void {
    $this->basket = createBasket();

    $this->basketService = BasketManager::service($this->basket);
});

// ----------------------------

test('successfully clear the current basket', function (): void {
    $this->basketService->clear();

    $currentBasket = $this->basketService->get();

    expect($currentBasket->getKey())->not->toBe($this->basket->getKey());
});

test('successfully receive basket', function (): void {
    $fullBasket = $this->basketService->get();

    expect($fullBasket->relationLoaded(BasketDictionary::RELATIONSHIP_BASKET_PRODUCT_LIST))->toBeTrue()
        ->and($fullBasket->relationLoaded(BasketDictionary::RELATIONSHIP_BASKET_COUPON_LIST))->toBeTrue()
        ->and($fullBasket->relationLoaded(BasketDictionary::RELATIONSHIP_BASKET_DISCOUNT_LIST))->toBeTrue();
});

// PRODUCTS

test('successfully receive product list in basket', function (): void {
    $blankProductFirst = createBasketBlankProduct($this->basket);
    $blankProductSecond = createBasketBlankProduct($this->basket);

    $products = $this->basketService->refresh()->getProductList();

    /** @var BasketProduct $blankProductDataFirst */
    $blankProductDataFirst = $products->first();
    /** @var BasketProduct $blankProductDataSecond */
    $blankProductDataSecond = $products->last();

    expect($products)->toHaveCount(2)
        ->and($blankProductDataFirst->getKey())->toBe($blankProductFirst->getKey())
        ->and($blankProductDataSecond->getKey())->toBe($blankProductSecond->getKey());
});

test('successfully add a product to basket', function (): void {
    [$product] = createActiveProductWithWarehouse();
    $data = AddBasketProductData::from(makeBasketProductData($product, [
        BasketProductDictionary::FIELD_QUANTITY => random_int(1, 5),
    ]));

    $this->basketService->addProduct($data);

    /** @var BasketProduct $findBasketProduct */
    $findBasketProduct = $this->basketService->getProductList()
        ->firstWhere(ProductDictionary::FIELD_RELATION_ID, $product->getKey());

    expect($findBasketProduct->getProductId())->toBe($product->getKey())
        ->and($findBasketProduct->quantity)->toBe($data->quantity)
        ->and($findBasketProduct->title)->toBe($data->title);
});
test('should throw an error when adding a product to a non-editable basket', function (): void {
    createOrder()->forceFill([BasketDictionary::FIELD_RELATION_ID => $this->basket->getKey()])->save();

    $this->basketService->addProduct(AddBasketProductData::from(makeBasketProductData(createProduct())));
})
    ->throws(BasketDisableChange::class);
test('should throw an error when adding a non-existent product in basket', function (): void {
    $this->basketService->addProduct(AddBasketProductData::from([
        'productId' => Str::uuid()->toString(),
        ...makeBasketBlankProductData(),
    ]));
})
    ->throws(ProductNotFound::class);
test('should throw an error when adding a product whose has forbidden status in basket', function (): void {
    [$product] = createActiveProductWithWarehouse([
        ProductDictionary::FIELD_STATUS => fake()->randomElement(ProductStatusEnum::disableAddInBasket()),
    ]);

    $this->basketService->addProduct(AddBasketProductData::from(makeBasketProductData($product)));
})
    ->throws(BasketProductRootDisableAddInBasket::class);
test('should throw an error when adding a product whose out-of-stock in basket', function (): void {
    [$product] = createActiveProductWithWarehouse([WarehouseProductDictionary::FIELD_QUANTITY => 0]);

    $this->basketService->addProduct(AddBasketProductData::from(makeBasketProductData($product)));
})
    ->throws(BasketProductOutStock::class);
test('should throw an error when adding a product whose minimal is not a multiple of a quantity in basket', function (): void {
    [$product] = createActiveProductWithWarehouse([ProductDictionary::FIELD_MINIMAL => 5]);

    makeBasketProductData($product, [BasketProductDictionary::FIELD_QUANTITY => random_int(1, 4)]);
    $this->basketService->addProduct(AddBasketProductData::from(
        makeBasketProductData($product, [BasketProductDictionary::FIELD_QUANTITY => random_int(1, 4)]))
    );

    $this->basketService->addProduct(AddBasketProductData::from(makeBasketProductData($product, [
        BasketProductDictionary::FIELD_QUANTITY => random_int(6, 9),
    ])));
})
    ->throws(BasketProductMinimalNotMultipleQuantity::class);
test('should throw an error when adding a product whose stock limit has been exceeded in basket', function (): void {
    [$product] = createActiveProductWithWarehouse([WarehouseProductDictionary::FIELD_QUANTITY => random_int(1, 10)]);

    $this->basketService->addProduct(AddBasketProductData::from(makeBasketProductData($product, [
        BasketProductDictionary::FIELD_QUANTITY => random_int(11, 19),
    ])));
})
    ->throws(BasketProductStockLimitHasBeenExceeded::class);
test('successfully update quantity when adding an existing product in basket', function (): void {
    [$product] = createActiveProductWithWarehouse();

    createBasketProduct($this->basket, $product);

    $data = AddBasketProductData::from(
        makeBasketProductData($product, [BasketProductDictionary::FIELD_QUANTITY => random_int(2, 8)])
    );

    $this->basketService->addProduct($data);

    /** @var BasketProduct $findBasketProduct */
    $findBasketProduct = $this->basketService->getProductList()
        ->firstWhere(ProductDictionary::FIELD_RELATION_ID, $product->getKey());

    expect($findBasketProduct->getProductId())->toBe($product->getKey())
        ->and($findBasketProduct->quantity)->toBe($data->quantity);
});

test('successfully attach a product to basket', function (): void {
    [$product] = createActiveProductWithWarehouse();

    $data = AttachBasketProductData::from([
        'productId' => $product->getKey(),
        BasketProductDictionary::FIELD_QUANTITY => random_int(1, 5),
    ]);
    $this->basketService->attachProduct($data);

    /** @var BasketProduct $findBasketProduct */
    $findBasketProduct = $this->basketService->getProductList()
        ->firstWhere(ProductDictionary::FIELD_RELATION_ID, $product->getKey());

    expect($findBasketProduct->getProductId())->toBe($product->getKey())
        ->and($findBasketProduct->quantity)->toBe($data->quantity);
});
test('should throw an error when attaching a product to a non-editable basket', function (): void {
    createOrder()->forceFill([BasketDictionary::FIELD_RELATION_ID => $this->basket->getKey()])->save();

    $this->basketService->attachProduct(AttachBasketProductData::from([
        'productId' => createProduct()->getKey(),
        BasketProductDictionary::FIELD_QUANTITY => random_int(1, 5),
    ]));
})
    ->throws(BasketDisableChange::class);
test('should throw an error when attaching a non-existent product in basket', function (): void {
    $this->basketService->attachProduct(AttachBasketProductData::from([
        'productId' => Str::uuid()->toString(),
        BasketProductDictionary::FIELD_QUANTITY => random_int(1, 5),
    ]));
})
    ->throws(ProductNotFound::class);
test('should throw an error when attaching a product whose has forbidden status in basket', function (): void {
    [$product] = createActiveProductWithWarehouse([
        ProductDictionary::FIELD_STATUS => fake()->randomElement(ProductStatusEnum::disableAddInBasket()),
    ]);
    $this->basketService->attachProduct(AttachBasketProductData::from([
        'productId' => $product->getKey(),
        BasketProductDictionary::FIELD_QUANTITY => random_int(1, 5),
    ]));
})
    ->throws(BasketProductRootDisableAddInBasket::class);
test('should throw an error when attaching a product whose out-of-stock in basket', function (): void {
    [$product] = createActiveProductWithWarehouse(['quantity' => 0]);

    $this->basketService->attachProduct(AttachBasketProductData::from([
        'productId' => $product->getKey(),
        BasketProductDictionary::FIELD_QUANTITY => random_int(1, 5),
    ]));
})
    ->throws(BasketProductOutStock::class);
test('should throw an error when attaching a product whose minimal is not a multiple of a quantity in basket', function (): void {
    [$product] = createActiveProductWithWarehouse(['minimal' => 5]);

    $this->basketService->attachProduct(AttachBasketProductData::from([
        'productId' => $product->getKey(),
        BasketProductDictionary::FIELD_QUANTITY => random_int(1, 4),
    ]));

    $this->basketService->attachProduct(AttachBasketProductData::from([
        'productId' => $product->getKey(),
        BasketProductDictionary::FIELD_QUANTITY => random_int(6, 10),
    ]));
})
    ->throws(BasketProductMinimalNotMultipleQuantity::class);
test('should throw an error when attaching a product whose stock limit has been exceeded in basket', function (): void {
    [$product] = createActiveProductWithWarehouse(['quantity' => random_int(1, 10)]);

    $this->basketService->attachProduct(AttachBasketProductData::from([
        'productId' => $product->getKey(),
        BasketProductDictionary::FIELD_QUANTITY => random_int(11, 20),
    ]));
})
    ->throws(BasketProductStockLimitHasBeenExceeded::class);
test('successfully update quantity when attaching an existing product in basket', function (): void {
    [$product] = createActiveProductWithWarehouse();

    createBasketProduct($this->basket, $product);

    $data = AttachBasketProductData::from([
        'productId' => $product->getKey(),
        BasketProductDictionary::FIELD_QUANTITY => random_int(2, 8),
    ]);

    $this->basketService->attachProduct($data);

    /** @var BasketProduct $findBasketProduct */
    $findBasketProduct = $this->basketService->getProductList()
        ->firstWhere(ProductDictionary::FIELD_RELATION_ID, $product->getKey());

    expect($findBasketProduct->getProductId())->toBe($product->getKey())
        ->and($findBasketProduct->quantity)->toBe($data->quantity);
});

test('successfully delete product from basket', function (): void {
    $product = createProduct();
    createBasketProduct($this->basket, $product);

    $this->basketService->deleteProduct(DeleteBasketProductData::fromEntity($product));

    $findBasketProduct = $this->basketService->getProductList()
        ->firstWhere(ProductDictionary::FIELD_RELATION_ID, $product->getKey());

    expect($findBasketProduct)->toBeNull();
});
test('should throw an error when deleting a product to a non-editable basket', function (): void {
    [$product] = createActiveProductWithWarehouse();
    createBasketProduct($this->basket, $product);
    createOrder()->forceFill([BasketDictionary::FIELD_RELATION_ID => $this->basket->getKey()])->save();

    $this->basketService->deleteProduct(DeleteBasketProductData::fromEntity($product));
})
    ->throws(BasketDisableChange::class);
test('should throw an error when trying to delete a non-existent product in basket', function (): void {
    $this->basketService->deleteProduct(DeleteBasketProductData::from(['productId' => Str::uuid()->toString()]));
})
    ->throws(BasketProductNotFound::class);

test('successfully delete product list from basket', function (): void {
    $product = createProduct();
    createBasketProduct($this->basket, $product);

    $this->basketService->deleteProductList(DeleteBasketProductListData::fromEntity($product));

    expect($this->basketService->getProductList())->toHaveCount(0);
});
test('should throw an error when deleting a product list to a non-editable basket', function (): void {
    $product = createProduct();
    createBasketProduct($this->basket, $product);
    createOrder()->forceFill([BasketDictionary::FIELD_RELATION_ID => $this->basket->getKey()])->save();

    $this->basketService->deleteProductList(DeleteBasketProductListData::fromEntity($product));
})
    ->throws(BasketDisableChange::class);

// ---

test('successfully add a blank product to basket', function (): void {
    $data = CreateBasketProductData::from(makeBasketBlankProductData());

    $this->basketService->addBlankProduct($data);

    /** @var BasketProduct $findBasketProduct */
    $findBasketProduct = $this->basketService->getProductList()
        ->firstWhere(BasketProductDictionary::FIELD_TITLE, $data->title);

    expect($findBasketProduct->title)->toBe($data->title)
        ->and($findBasketProduct->quantity)->toBe($data->quantity);
});
test('should throw an error when adding an blank product to a non-editable basket', function (): void {
    createOrder()->forceFill([BasketDictionary::FIELD_RELATION_ID => $this->basket->getKey()])->save();

    $this->basketService->addBlankProduct(CreateBasketProductData::from(makeBasketBlankProductData()));
})
    ->throws(BasketDisableChange::class);
test('successfully update quantity when adding an existing blank product in basket', function (): void {
    $data = CreateBasketProductData::from(createBasketBlankProduct($this->basket)->toArray());

    $this->basketService->addBlankProduct($data);

    /** @var BasketProduct $findBasketProduct */
    $findBasketProduct = $this->basketService->getProductList()
        ->firstWhere(BasketProductDictionary::FIELD_TITLE, $data->title);

    expect($findBasketProduct->title)->toBe($data->title)
        ->and($findBasketProduct->quantity)->toBe($data->quantity);
});

test('successfully delete blank product from basket', function (): void {
    $blankProduct = createBasketBlankProduct($this->basket);

    $this->basketService->deleteBlankProduct(DeleteBasketBlankProductData::fromEntity($blankProduct));

    $findBasketProduct = $this->basketService->getProductList()
        ->firstWhere(BasketProductDictionary::FIELD_ID, $blankProduct->getKey());

    expect($findBasketProduct)->toBeNull();
});
test('should throw an error when deleting an blank product to a non-editable basket', function (): void {
    $blankProduct = createBasketBlankProduct($this->basket);
    createOrder()->forceFill([BasketDictionary::FIELD_RELATION_ID => $this->basket->getKey()])->save();

    $this->basketService->deleteBlankProduct(DeleteBasketBlankProductData::fromEntity($blankProduct));
})
    ->throws(BasketDisableChange::class);

test('successfully clean product list in basket', function (): void {
    createBasketBlankProduct($this->basket);
    createBasketBlankProduct($this->basket);

    $this->basketService->clearProductList();

    $products = $this->basketService->refresh()->getProductList();

    expect($products->isEmpty())->toBeTrue();
});

// -- SYNC

test('should auto-delete product if product quantity zero in basket', function (): void {
    $blankProduct = createBasketBlankProduct($this->basket);
    [$product] = createActiveProductWithWarehouse();
    createBasketProduct($this->basket, $product, [BasketProductDictionary::FIELD_QUANTITY => 0]);

    $this->basketService->refresh();

    $products = $this->basketService->getProductList();

    /** @var BasketProduct $findBlankProduct */
    $findBlankProduct = $products->first();

    expect($products)->toHaveCount(1)
        ->and($findBlankProduct->getKey())->toBe($blankProduct->getKey());
})
    ->skip('Since the quantity of the product is zero, the product is not displayed in basket');
test('should auto-delete product if a non-existent product in basket', function (): void {
    $blankProduct = createBasketBlankProduct($this->basket);
    [$product] = createActiveProductWithWarehouse();
    createBasketProduct($this->basket, $product);
    $product->delete();

    $this->basketService->refresh();

    $products = $this->basketService->getProductList();

    /** @var BasketProduct $findBlankProduct */
    $findBlankProduct = $products->first();

    expect($products)->toHaveCount(1)
        ->and($findBlankProduct->getKey())->toBe($blankProduct->getKey());
});
test('should auto-delete product if it an out-of-stock in basket', function (): void {
    $blankProduct = createBasketBlankProduct($this->basket);
    [$product] = createActiveProductWithWarehouse([WarehouseProductDictionary::FIELD_QUANTITY => 0]);
    createBasketProduct($this->basket, $product, [BasketProductDictionary::FIELD_QUANTITY => random_int(100, 1000)]);

    $this->basketService->refresh();

    $products = $this->basketService->getProductList();

    /** @var BasketProduct $findBlankProduct */
    $findBlankProduct = $products->first();

    expect($products)->toHaveCount(1)
        ->and($findBlankProduct->getKey())->toBe($blankProduct->getKey());
});
test('should auto-delete product if product has forbidden status in order', function (): void {
    $blankProduct = createBasketBlankProduct($this->basket);
    [$product] = createActiveProductWithWarehouse([
        ProductDictionary::FIELD_STATUS => fake()->randomElement(ProductStatusEnum::disableAddInOrder()),
    ]);
    createBasketProduct($this->basket, $product);

    $this->basketService->refresh();

    $products = $this->basketService->getProductList();

    /** @var BasketProduct $findBlankProduct */
    $findBlankProduct = $products->first();

    expect($products)->toHaveCount(1)
        ->and($findBlankProduct->getKey())->toBe($blankProduct->getKey());
});
test('should auto-delete product if product minimal is not a multiple of a quantity in basket', function (): void {
    $blankProduct = createBasketBlankProduct($this->basket);
    [$product] = createActiveProductWithWarehouse([ProductDictionary::FIELD_MINIMAL => 5]);
    createBasketProduct($this->basket, $product, [BasketProductDictionary::FIELD_QUANTITY => random_int(1, 4)]);

    $this->basketService->refresh();

    $products = $this->basketService->getProductList();

    /** @var BasketProduct $findBlankProduct */
    $findBlankProduct = $products->first();

    expect($products)->toHaveCount(1)
        ->and($findBlankProduct->getKey())->toBe($blankProduct->getKey());
});
test('should auto-delete product if product stock limit has been exceeded in basket', function (): void {
    $blankProduct = createBasketBlankProduct($this->basket);
    [$product] = createActiveProductWithWarehouse([WarehouseProductDictionary::FIELD_QUANTITY => random_int(1, 10)]);
    createBasketProduct($this->basket, $product, [BasketProductDictionary::FIELD_QUANTITY => random_int(11, 20)]);

    $this->basketService->refresh();

    $products = $this->basketService->getProductList();

    /** @var BasketProduct $findBlankProduct */
    $findBlankProduct = $products->first();

    expect($products)->toHaveCount(1)
        ->and($findBlankProduct->getKey())->toBe($blankProduct->getKey());
});

// COUPONS

test('successfully receive coupon list in basket', function (): void {
    createBasketBlankProduct($this->basket);

    $couponFirst = createCoupon();
    createBasketCoupon($this->basket, $couponFirst);

    $couponSecond = createCoupon();
    createBasketCoupon($this->basket, $couponSecond);

    $coupons = $this->basketService->refresh()->getCouponList();

    /** @var BasketCoupon $findCouponFirst */
    $findCouponFirst = $coupons
        ->firstWhere(static fn (BasketCoupon $coupon) => $coupon->getCouponId() === $couponFirst->getKey());
    /** @var BasketCoupon $findCouponSecond */
    $findCouponSecond = $coupons
        ->firstWhere(static fn (BasketCoupon $coupon) => $coupon->getCouponId() === $couponSecond->getKey());

    expect($coupons)->toHaveCount(2)
        ->and($findCouponFirst->getCouponId())->toBe($couponFirst->getKey())
        ->and($findCouponSecond->getCouponId())->toBe($couponSecond->getKey());
});

test('successfully apply a coupon to basket', function (): void {
    createBasketBlankProduct($this->basket);
    $coupon = createCoupon();

    $this->basketService->refresh()->applyCoupon(ApplyBasketCouponData::fromEntity($coupon));

    /** @var BasketCoupon $findBasketCoupon */
    $findBasketCoupon = $this->basketService->getCouponList()
        ->firstWhere(CouponDictionary::FIELD_RELATION_ID, $coupon->getKey());

    expect($findBasketCoupon->getCouponId())->toBe($coupon->getKey());
});
test('should throw an error when applying a coupon to an empty basket', function (): void {
    $this->basketService->applyCoupon(ApplyBasketCouponData::fromEntity(createCoupon()));
})
    ->throws(BasketIsEmpty::class);
test('should throw an error when applying an already applied coupon in basket', function (): void {
    createBasketBlankProduct($this->basket);
    $coupon = createCoupon();
    createBasketCoupon($this->basket, $coupon);
    $this->basketService->refresh();

    $this->basketService->applyCoupon(ApplyBasketCouponData::fromEntity($coupon));
})
    ->throws(BasketCouponAlreadyApplied::class);
test('should throw an error when applying multiple single-use coupons in basket', function (): void {
    createBasketBlankProduct($this->basket);
    $couponFirst = createCoupon();
    createBasketCoupon($this->basket, $couponFirst);
    $couponSecond = createCoupon([CouponDictionary::FIELD_IS_MULTI => false]);

    $this->basketService->refresh()->applyCoupon(ApplyBasketCouponData::fromEntity($couponSecond));
})
    ->throws(BasketCouponMultiNotAllowed::class);
test('should throw an error when applying a coupon if it limit has ended in basket', function (): void {
    createBasketBlankProduct($this->basket);

    $coupon = createCoupon();
    $coupon->update([CouponDictionary::FIELD_LIMIT => 0]);

    $this->basketService->refresh()->applyCoupon(ApplyBasketCouponData::fromEntity($coupon));
})
    ->throws(CouponLimitHasEnded::class);
test('should throw an error when applying a coupon if it did not started in basket', function (): void {
    createBasketBlankProduct($this->basket);

    $coupon = createCoupon();
    $coupon->update([CouponDictionary::FIELD_START_AT => now()->addDays(5)]);

    $this->basketService->refresh()->applyCoupon(ApplyBasketCouponData::fromEntity($coupon));
})
    ->throws(CouponNotStarted::class);
test('should throw an error when applying a coupon if it expired in basket', function (): void {
    createBasketBlankProduct($this->basket);

    $coupon = createCoupon();
    $coupon->update([CouponDictionary::FIELD_END_AT => now()->subDays(5)]);

    $this->basketService->refresh()->applyCoupon(ApplyBasketCouponData::fromEntity($coupon));
})
    ->throws(CouponExpired::class);
test('should handle applying a coupon with specific conditions correctly in basket', function (): void {
    // ...
})
    ->skip('Not implemented yet');

test('successfully cancel a coupon in basket', function (): void {
    createBasketBlankProduct($this->basket);
    $coupon = createCoupon();
    createBasketCoupon($this->basket, $coupon);

    $this->basketService->refresh()->cancelCoupon(CancelBasketCouponData::fromEntity($coupon));

    $coupons = $this->basketService->getCouponList();

    expect($coupons)->toHaveCount(0);
});
test('should throw an error when trying to cancel a coupon to a non-editable basket', function (): void {
    $this->basketService->applyCoupon(ApplyBasketCouponData::fromEntity(createCoupon()));
})
    ->throws(BasketIsEmpty::class);
test('should throw an error when trying to cancel a coupon that was not applied in basket', function (): void {
    createBasketBlankProduct($this->basket);

    $this->basketService->refresh()->cancelCoupon(CancelBasketCouponData::fromEntity(createCoupon()));
})
    ->throws(BasketCouponNotFound::class);

test('successfully clean coupon list in basket', function (): void {
    createBasketBlankProduct($this->basket);

    $couponFirst = createCoupon();
    createBasketCoupon($this->basket, $couponFirst);

    $couponSecond = createCoupon();
    createBasketCoupon($this->basket, $couponSecond);

    $this->basketService->refresh()->clearCouponList();

    $coupons = $this->basketService->refresh()->getCouponList();

    expect($coupons->isEmpty())->toBeTrue();
});

// -- SYNC

test('successfully clean coupon list if basket is empty', function (): void {
    createBasketCoupon($this->basket, createCoupon());
    createBasketCoupon($this->basket, createCoupon());

    $coupons = $this->basketService->refresh()->getCouponList();

    expect($coupons)->toHaveCount(0);
});
test('should auto-delete coupon if coupon limit has ended in basket', function (): void {
    createBasketBlankProduct($this->basket);

    $basketCoupon = createBasketCoupon($this->basket, createCoupon());

    $coupon = createCoupon();
    $coupon->update([CouponDictionary::FIELD_LIMIT => 0]);
    createBasketCoupon($this->basket, $coupon);

    $coupons = $this->basketService->refresh()->getCouponList();

    /** @var BasketCoupon $findBasketCoupon */
    $findBasketCoupon = $coupons->first();

    expect($coupons)->toHaveCount(1)
        ->and($findBasketCoupon->getKey())->toBe($basketCoupon->getKey());
});
test('should auto-delete coupon if coupon has not started yet in basket', function (): void {
    createBasketBlankProduct($this->basket);

    $basketCoupon = createBasketCoupon($this->basket, createCoupon());

    $coupon = createCoupon();
    $coupon->update([CouponDictionary::FIELD_START_AT => now()->addDays(5)]);
    createBasketCoupon($this->basket, $coupon);

    $coupons = $this->basketService->refresh()->getCouponList();

    /** @var BasketCoupon $findBasketCoupon */
    $findBasketCoupon = $coupons->first();

    expect($coupons)->toHaveCount(1)
        ->and($findBasketCoupon->getKey())->toBe($basketCoupon->getKey());
});
test('should auto-delete coupon if coupon has expired in basket', function (): void {
    createBasketBlankProduct($this->basket);

    $basketCoupon = createBasketCoupon($this->basket, createCoupon());

    $coupon = createCoupon();
    $coupon->update([CouponDictionary::FIELD_END_AT => now()->subDays(5)]);
    createBasketCoupon($this->basket, $coupon);

    $coupons = $this->basketService->refresh()->getCouponList();

    /** @var BasketCoupon $findBasketCoupon */
    $findBasketCoupon = $coupons->first();

    expect($coupons)->toHaveCount(1)
        ->and($findBasketCoupon->getKey())->toBe($basketCoupon->getKey());
});

// DISCOUNTS

test('should applied discount list in basket', function (): void {
    createBasketBlankProduct($this->basket);

    $discountFirst = createDiscount();
    createBasketDiscount($this->basket, $discountFirst);

    $discountSecond = createDiscount();
    createBasketDiscount($this->basket, $discountSecond);

    $discounts = $this->basketService->refresh()->getDiscountList();

    /** @var BasketDiscount $findDiscountFirst */
    $findDiscountFirst = $discounts
        ->firstWhere(static fn (BasketDiscount $discount) => $discount->getDiscountId() === $discountFirst->getKey());
    /** @var BasketDiscount $findDiscountSecond */
    $findDiscountSecond = $discounts
        ->firstWhere(static fn (BasketDiscount $discount) => $discount->getDiscountId() === $discountSecond->getKey());

    expect($discounts)->toHaveCount(2)
        ->and($findDiscountFirst->getDiscountId())->toBe($discountFirst->getKey())
        ->and($findDiscountSecond->getDiscountId())->toBe($discountSecond->getKey());
});

test('successfully apply a discount to basket', function (): void {
    createBasketBlankProduct($this->basket);
    $discount = createDiscount();

    $this->basketService->refresh()->applyDiscount(ApplyBasketDiscountData::fromEntity($discount));

    /** @var BasketDiscount $findBasketDiscount */
    $findBasketDiscount = $this->basketService->getDiscountList()
        ->firstWhere(DiscountDictionary::FIELD_RELATION_ID, $discount->getKey());

    expect($findBasketDiscount->getDiscountId())->toBe($discount->getKey());
});
test('should throw an error when applying a discount to an empty basket', function (): void {
    $this->basketService->applyDiscount(ApplyBasketDiscountData::fromEntity(createDiscount()));
})
    ->throws(BasketIsEmpty::class);
test('should throw an error when applying an already applied discount in basket', function (): void {
    createBasketBlankProduct($this->basket);
    $discount = createDiscount();
    createBasketDiscount($this->basket, $discount);
    $this->basketService->refresh();

    $this->basketService->refresh()->applyDiscount(ApplyBasketDiscountData::fromEntity($discount));
})
    ->throws(BasketDiscountAlreadyApplied::class);
test('should throw an error when applying multiple single-use discounts in basket', function (): void {
    createBasketBlankProduct($this->basket);
    $discountFirst = createDiscount();
    createBasketDiscount($this->basket, $discountFirst);
    $discountSecond = createDiscount([DiscountDictionary::FIELD_IS_MULTI => false]);

    $this->basketService->refresh()->applyDiscount(ApplyBasketDiscountData::fromEntity($discountSecond));
})
    ->throws(BasketDiscountMultiNotAllowed::class);
test('should throw an error when applying a discount if it limit has ended in basket', function (): void {
    createBasketBlankProduct($this->basket);

    $discount = createDiscount();
    $discount->update([DiscountDictionary::FIELD_LIMIT => 0]);

    $this->basketService->refresh()->applyDiscount(ApplyBasketDiscountData::fromEntity($discount));
})
    ->throws(DiscountLimitHasEnded::class);
test('should throw an error when applying a discount if it did not started in basket', function (): void {
    createBasketBlankProduct($this->basket);

    $discount = createDiscount();
    $discount->update([DiscountDictionary::FIELD_START_AT => now()->addDays(5)]);

    $this->basketService->refresh()->applyDiscount(ApplyBasketDiscountData::fromEntity($discount));
})
    ->throws(DiscountNotStarted::class);
test('should throw an error when applying a discount if it expired in basket', function (): void {
    createBasketBlankProduct($this->basket);

    $discount = createDiscount();
    $discount->update([DiscountDictionary::FIELD_END_AT => now()->subDays(5)]);

    $this->basketService->refresh()->applyDiscount(ApplyBasketDiscountData::fromEntity($discount));
})
    ->throws(DiscountExpired::class);
test('should handle applying a discount with specific conditions correctly in basket', function (): void {
    // ...
})
    ->skip('Not implemented yet');

test('successfully cancel a discount in basket', function (): void {
    createBasketBlankProduct($this->basket);
    $discount = createDiscount();
    createBasketDiscount($this->basket, $discount);

    $this->basketService->refresh()->cancelDiscount(CancelBasketDiscountData::fromEntity($discount));

    $discounts = $this->basketService->getDiscountList();

    expect($discounts)->toHaveCount(0);
});
test('should throw an error when trying to cancel a discount to an empty basket', function (): void {
    $discount = createDiscount();
    createBasketDiscount($this->basket, $discount);

    $this->basketService->cancelDiscount(CancelBasketDiscountData::fromEntity($discount));
})
    ->throws(BasketIsEmpty::class);
test('should throw an error when trying to cancel a discount that was not applied in basket', function (): void {
    createBasketBlankProduct($this->basket);

    $this->basketService->refresh()->cancelDiscount(CancelBasketDiscountData::fromEntity(createDiscount()));
})
    ->throws(BasketDiscountNotFound::class);

test('successfully clean discount list in basket', function (): void {
    createBasketBlankProduct($this->basket);

    $discountFirst = createDiscount();
    createBasketDiscount($this->basket, $discountFirst);

    $discountSecond = createDiscount();
    createBasketDiscount($this->basket, $discountSecond);

    $this->basketService->refresh()->clearDiscountList();

    $discounts = $this->basketService->refresh()->getDiscountList();

    expect($discounts->isEmpty())->toBeTrue();
});

// -- SYNC

test('successfully clean discount list if basket is empty', function (): void {
    createBasketDiscount($this->basket, createDiscount());
    createBasketDiscount($this->basket, createDiscount());

    $discounts = $this->basketService->refresh()->getDiscountList();

    expect($discounts)->toHaveCount(0);
});
test('should auto-delete discount if discount limit has ended in basket', function (): void {
    createBasketBlankProduct($this->basket);

    $basketDiscount = createBasketDiscount($this->basket, createDiscount());

    $discount = createDiscount();
    $discount->update([DiscountDictionary::FIELD_LIMIT => 0]);
    createBasketDiscount($this->basket, $discount);

    $discounts = $this->basketService->refresh()->getDiscountList();

    /** @var BasketDiscount $findBasketDiscount */
    $findBasketDiscount = $discounts->first();

    expect($discounts)->toHaveCount(1)
        ->and($findBasketDiscount->getKey())->toBe($basketDiscount->getKey());
});
test('should auto-delete discount if discount has not started yet in basket', function (): void {
    createBasketBlankProduct($this->basket);

    $basketDiscount = createBasketDiscount($this->basket, createDiscount());

    $discount = createDiscount();
    $discount->update([DiscountDictionary::FIELD_START_AT => now()->addDays(5)]);
    createBasketDiscount($this->basket, $discount);

    $discounts = $this->basketService->refresh()->getDiscountList();

    /** @var BasketDiscount $findBasketDiscount */
    $findBasketDiscount = $discounts->first();

    expect($discounts)->toHaveCount(1)
        ->and($findBasketDiscount->getKey())->toBe($basketDiscount->getKey());
});
test('should auto-delete discount if discount has expired in basket', function (): void {
    createBasketBlankProduct($this->basket);

    $basketDiscount = createBasketDiscount($this->basket, createDiscount());

    $discount = createDiscount();
    $discount->update([DiscountDictionary::FIELD_END_AT => now()->subDays(5)]);
    createBasketDiscount($this->basket, $discount);

    $discounts = $this->basketService->refresh()->getDiscountList();

    /** @var BasketDiscount $findBasketDiscount */
    $findBasketDiscount = $discounts->first();

    expect($discounts)->toHaveCount(1)
        ->and($findBasketDiscount->getKey())->toBe($basketDiscount->getKey());
});

// ----------------------------

/** @return array<Basket, object<Collection<Product>, Collection<Coupon>, Collection<Discount>>> */
function createFullBasket(
    int $productCount = 2,
    int $blankProductCount = 1,
    int $couponCount = 1,
    int $discountCount = 1,
): array {
    $basket = createBasket();

    $source = (object) [
        'productList' => collect(),
        'blancProductList' => collect(),
        'couponList' => collect(),
        'discountList' => collect(),
    ];

    for ($i = 0; $i < $productCount; ++$i) {
        [$product] = createActiveProductWithWarehouse();

        $source->productList->add($product);
        createBasketProduct($basket, $product);
    }

    for ($i = 0; $i < $blankProductCount; ++$i) {
        $blankProduct = createBasketBlankProduct($basket);
        $source->blancProductList->add($blankProduct);
    }

    for ($i = 0; $i < $couponCount; ++$i) {
        $coupon = createCoupon();

        $source->couponList->add($coupon);
        createBasketCoupon($basket, $coupon);
    }

    for ($i = 0; $i < $discountCount; ++$i) {
        $discount = createDiscount();

        $source->discountList->add($discount);
        createBasketDiscount($basket, $discount);
    }

    $basket = $basket->load('productList', 'couponList', 'discountList');

    return [$basket, $source];
}

function makeBasketData(array $attributes = []): array
{
    return [
        'sessionId' => Arr::get($attributes, 'sessionId', Str::random(40)),
    ];
}

function createBasket(array $attributes = []): Basket
{
    $data = makeBasketData($attributes);

    $sessionId = Arr::get($data, 'sessionId');
    unset($data['sessionId']);

    return Basket::factory()->create([
        'session_id' => $sessionId,
        ...$data,
    ]);
}

function makeBasketBlankProductData(array $attributes = []): array
{
    return [
        BasketProductDictionary::FIELD_TITLE => Arr::get(
            $attributes,
            BasketProductDictionary::FIELD_TITLE,
            fake()->sentence
        ),
        BasketProductDictionary::FIELD_ANNOTATION => Arr::get(
            $attributes,
            BasketProductDictionary::FIELD_ANNOTATION,
            fake()->text
        ),

        BasketProductDictionary::FIELD_PRICE => Arr::get(
            $attributes,
            BasketProductDictionary::FIELD_PRICE,
            random_int(1000, 100000)
        ),

        BasketProductDictionary::FIELD_QUANTITY => Arr::get(
            $attributes,
            BasketProductDictionary::FIELD_QUANTITY,
            random_int(1, 10)
        ),
    ];
}
function createBasketBlankProduct(Basket $basket, array $attributes = []): BasketProduct
{
    return $basket->productList()->create(makeBasketBlankProductData($attributes));
}

function makeBasketProductData(Product $product, array $attributes = []): array
{
    return [
        'productId' => $product->getKey(),
        ...makeBasketBlankProductData(array_filter([
            BasketProductDictionary::FIELD_TITLE => Arr::get(
                $attributes,
                BasketProductDictionary::FIELD_TITLE,
                $product->title
            ),
            BasketProductDictionary::FIELD_ANNOTATION => Arr::get(
                $attributes,
                BasketProductDictionary::FIELD_ANNOTATION,
                $product->annotation
            ),

            BasketProductDictionary::FIELD_PRICE => Arr::get(
                $attributes,
                BasketProductDictionary::FIELD_PRICE,
                $product->price
            ),
            BasketProductDictionary::FIELD_CURRENCY => Arr::get(
                $attributes,
                BasketProductDictionary::FIELD_CURRENCY,
                $product->currency
            ),
            BasketProductDictionary::FIELD_QUANTITY => Arr::get(
                $attributes,
                BasketProductDictionary::FIELD_QUANTITY,
            ),
        ])),
    ];
}
function createBasketProduct(Basket $basket, Product $product, array $attributes = []): BasketProduct
{
    $attributes = makeBasketProductData($product, $attributes);
    $attributes = [
        ...$attributes,
        ProductDictionary::FIELD_RELATION_ID => $attributes['productId'] ?? null,
    ];

    return $basket->productList()->create($attributes);
}

function makeBasketCouponData(Coupon $coupon, array $attributes = []): array
{
    return [
        CouponDictionary::FIELD_RELATION_ID => $coupon->getKey(),

        BasketCouponDictionary::FIELD_TITLE => Arr::get($attributes, BasketCouponDictionary::FIELD_TITLE, $coupon->title),
        BasketCouponDictionary::FIELD_APPLIED_VALUE => Arr::get($attributes, BasketCouponDictionary::FIELD_APPLIED_VALUE, $coupon->value),
    ];
}
function createBasketCoupon(Basket $basket, Coupon $coupon, array $attributes = []): BasketCoupon
{
    if ($coupon->type === CouponTypeEnum::FIXED_AMOUNT) {
        $attributes[BasketCouponDictionary::FIELD_APPLIED_VALUE] = $coupon->value;
    } elseif ($coupon->type === CouponTypeEnum::PERCENTAGE) {
        ! $basket->relationLoaded(BasketDictionary::RELATIONSHIP_BASKET_PRODUCT_LIST) && $basket->load(BasketDictionary::RELATIONSHIP_BASKET_PRODUCT_LIST);

        $sum = $basket->productList->sum(static fn (BasketProduct $basketProduct) => $basketProduct->amount);
        $attributes[BasketCouponDictionary::FIELD_APPLIED_VALUE] = round($sum * ($coupon->value / 100));
    }

    return $basket->couponList()->create(makeBasketCouponData($coupon, $attributes));
}

function makeBasketDiscountData(Discount $discount, array $attributes = []): array
{
    return [
        DiscountDictionary::FIELD_RELATION_ID => $discount->getKey(),

        BasketDiscountDictionary::FIELD_TITLE => Arr::get($attributes, BasketDiscountDictionary::FIELD_TITLE, $discount->title),
        BasketDiscountDictionary::FIELD_APPLIED_VALUE => Arr::get($attributes, BasketDiscountDictionary::FIELD_APPLIED_VALUE, random_int(1, 100)),
    ];
}
function createBasketDiscount(Basket $basket, Discount $discount, array $attributes = []): BasketDiscount
{
    if ($discount->type === DiscountTypeEnum::FIXED_AMOUNT) {
        $attributes[BasketDiscountDictionary::FIELD_APPLIED_VALUE] = $discount->value;
    } elseif ($discount->type === DiscountTypeEnum::PERCENTAGE) {
        ! $basket->relationLoaded(BasketDictionary::RELATIONSHIP_BASKET_PRODUCT_LIST) &&
        $basket->load(BasketDictionary::RELATIONSHIP_BASKET_PRODUCT_LIST);

        $sum = $basket->productList->sum(static fn (BasketProduct $basketProduct) => $basketProduct->amount);
        $attributes[BasketDiscountDictionary::FIELD_APPLIED_VALUE] = round($sum * ($discount->value / 100));
    }

    return $basket->discountList()->create(makeBasketDiscountData($discount, $attributes));
}
