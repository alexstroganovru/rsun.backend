<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Repositories\Contracts;

use Shop\Basket\Module\Data\BasketDiscount\CreateBasketDiscountData;
use Shop\Basket\Module\Data\BasketDiscount\UpdateBasketDiscountData;
use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Entities\BasketDiscount;
use Shop\Discount\Module\Entities\Discount;
use Shop\Discount\Module\Repositories\Contracts\DiscountRepositoryContract;

interface BasketDiscountRepositoryContract
{
    public function realDiscount(): DiscountRepositoryContract;

    // ---

    public function existsById(Basket $basket, string $basketDiscountId): bool;

    public function existsByDiscountId(Basket $basket, string $discountId): bool;

    public function findById(Basket $basket, string $basketDiscountId): BasketDiscount;

    public function findByDiscountId(Basket $basket, string $discountId): BasketDiscount;

    public function load(Basket $basket, string|array $relationship = []): Basket;

    public function create(Basket $basket, CreateBasketDiscountData $data): BasketDiscount;

    public function attach(Basket $basket, Discount $discount): BasketDiscount;

    public function update(
        Basket $basket,
        BasketDiscount $basketDiscount,
        UpdateBasketDiscountData $data
    ): void;

    public function deleteById(Basket $basket, string $basketDiscountId): void;

    public function deleteByDiscountId(Basket $basket, string $discountId): void;

    public function deleteAll(Basket $basket): void;
}
