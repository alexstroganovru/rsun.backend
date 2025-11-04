<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Repositories\Contracts;

use Shop\Basket\Module\Data\BasketCoupon\CreateBasketCouponData;
use Shop\Basket\Module\Data\BasketCoupon\UpdateBasketCouponData;
use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Entities\BasketCoupon;
use Shop\Coupon\Module\Entities\Coupon;
use Shop\Coupon\Module\Repositories\Contracts\CouponRepositoryContract;

interface BasketCouponRepositoryContract
{
    public function realCoupon(): CouponRepositoryContract;

    // ---

    public function existsById(Basket $basket, string $basketCouponId): bool;

    public function existsByCouponId(Basket $basket, string $couponId): bool;

    public function findById(Basket $basket, string $basketCouponId): BasketCoupon;

    public function findByCouponId(Basket $basket, string $couponId): BasketCoupon;

    public function load(Basket $basket, string|array $relationship = []): Basket;

    public function create(Basket $basket, CreateBasketCouponData $data): BasketCoupon;

    public function attach(Basket $basket, Coupon $coupon): BasketCoupon;

    public function update(
        Basket $basket,
        BasketCoupon $basketCoupon,
        UpdateBasketCouponData $data
    ): void;

    public function deleteById(Basket $basket, string $basketCouponId): void;

    public function deleteByCouponId(Basket $basket, string $couponId): void;

    public function deleteAll(Basket $basket): void;
}
