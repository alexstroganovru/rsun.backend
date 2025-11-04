<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Repositories\Contracts;

use Shop\Basket\Module\Data\Basket\CreateBasketData;
use Shop\Basket\Module\Entities\Basket;

interface BasketRepositoryContract
{
    public function product(): BasketProductRepositoryContract;

    public function coupon(): BasketCouponRepositoryContract;

    public function discount(): BasketDiscountRepositoryContract;

    // ---

    public function existsById(string $basketId): bool;

    public function existsBySessionId(string $sessionId): bool;

    public function findById(string $basketId): Basket;

    public function firstBySessionId(string $sessionId): Basket;

    public function fresh(Basket $basket): Basket;

    public function load(Basket $basket, string|array $relationship = []): Basket;

    public function create(CreateBasketData $request): Basket;
}
