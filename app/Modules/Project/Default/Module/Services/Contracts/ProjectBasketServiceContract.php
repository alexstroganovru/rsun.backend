<?php

declare(strict_types=1);

namespace Project\Default\Module\Services\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Project\Default\Module\Data\Basket\Coupon\ApplyProjectBasketCouponData;
use Project\Default\Module\Data\Basket\Coupon\CancelProjectBasketCouponData;
use Project\Default\Module\Data\Basket\Product\AddProjectBasketProductData;
use Project\Default\Module\Data\Basket\Product\DeleteProjectBasketProductData;
use Project\Default\Module\Data\Basket\Product\DeleteProjectBasketProductListData;
use Project\Product\Module\Entities\ProjectProduct;
use Shop\Basket\Module\Entities\Basket;

interface ProjectBasketServiceContract
{
    public function get(): Basket;

    public function clear(): self;

    /** @return Collection<ProjectProduct> */
    public function getExtendedProductList(): Collection;

    public function addProduct(AddProjectBasketProductData $data): self;

    public function deleteProduct(DeleteProjectBasketProductData $data): self;

    public function deleteProductList(DeleteProjectBasketProductListData $data): self;

    public function applyCoupon(ApplyProjectBasketCouponData $data): self;

    public function cancelCoupon(CancelProjectBasketCouponData $data): self;
}
