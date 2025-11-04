<?php

declare(strict_types=1);

namespace Http\Project\Module\Services\Contracts;

use Http\Project\Module\Http\Responses\Basket\BasketResponse;
use Http\Project\Module\Http\Responses\Basket\Product\Extended\BasketExtendedProductListResponse;
use Project\Default\Module\Data\Basket\Coupon\ApplyProjectBasketCouponData;
use Project\Default\Module\Data\Basket\Coupon\CancelProjectBasketCouponData;
use Project\Default\Module\Data\Basket\Product\AddProjectBasketProductData;
use Project\Default\Module\Data\Basket\Product\DeleteProjectBasketProductData;
use Project\Default\Module\Data\Basket\Product\DeleteProjectBasketProductListData;
use Shop\Basket\Module\Entities\Basket;

interface ProjectBasketHttpServiceContract
{
    public function get(): Basket;

    public function clear(): void;

    public function getData(): BasketResponse;

    public function getExtendedProductList(): BasketExtendedProductListResponse;

    public function addProduct(AddProjectBasketProductData $data): void;

    public function deleteProduct(DeleteProjectBasketProductData $data): void;

    public function deleteProductList(DeleteProjectBasketProductListData $data): void;

    public function applyCoupon(ApplyProjectBasketCouponData $data): void;

    public function cancelCoupon(CancelProjectBasketCouponData $data): void;
}
