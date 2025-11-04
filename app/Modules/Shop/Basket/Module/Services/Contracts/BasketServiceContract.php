<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Services\Contracts;

use Illuminate\Database\Eloquent\Collection;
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
use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Entities\BasketCoupon;
use Shop\Basket\Module\Entities\BasketDiscount;
use Shop\Basket\Module\Entities\BasketProduct;

interface BasketServiceContract
{
    public function get(): Basket;

    public function set(Basket $basket): self;

    public function refresh(): self;

    public function clear(): self;

    /** @return Collection<BasketProduct> */
    public function getProductList(): Collection;

    public function addProduct(AddBasketProductData $data): self;

    public function attachProduct(AttachBasketProductData $data): self;

    public function deleteProduct(DeleteBasketProductData $data): self;

    public function deleteProductList(DeleteBasketProductListData $data): self;

    public function addBlankProduct(CreateBasketProductData $data): self;

    public function deleteBlankProduct(DeleteBasketBlankProductData $data): self;

    public function clearProductList(): self;

    /** @return Collection<BasketCoupon> */
    public function getCouponList(): Collection;

    public function applyCoupon(ApplyBasketCouponData $data): self;

    public function cancelCoupon(CancelBasketCouponData $data): self;

    public function clearCouponList(): self;

    /** @return Collection<BasketDiscount> */
    public function getDiscountList(): Collection;

    public function applyDiscount(ApplyBasketDiscountData $data): self;

    public function cancelDiscount(CancelBasketDiscountData $data): self;

    public function clearDiscountList(): self;
}
