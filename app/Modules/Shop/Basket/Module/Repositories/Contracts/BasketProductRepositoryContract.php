<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Shop\Basket\Module\Data\BasketProduct\AddBasketProductData;
use Shop\Basket\Module\Data\BasketProduct\CreateBasketProductData;
use Shop\Basket\Module\Data\BasketProduct\UpdateBasketProductData;
use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Entities\BasketProduct;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Repositories\Contracts\ProductRepositoryContract;

interface BasketProductRepositoryContract
{
    public function realProduct(): ProductRepositoryContract;

    // ---

    public function existsById(Basket $basket, string $basketProductId): bool;

    public function existsByProductId(Basket $basket, string $productId): bool;

    public function findById(Basket $basket, string $basketProductId): BasketProduct;

    public function findByProductId(Basket $basket, string $productId): BasketProduct;

    public function findByProductTitle(Basket $basket, string $title): BasketProduct;

    public function getListByProductId(Basket $basket, array $productIdList): Collection;

    public function load(Basket $basket, string|array $relationship = []): Basket;

    public function fresh(Basket $basket, BasketProduct $basketProduct): BasketProduct;

    public function create(Basket $basket, CreateBasketProductData $data): BasketProduct;

    public function add(Basket $basket, AddBasketProductData $data): BasketProduct;

    public function attach(Basket $basket, Product $product): BasketProduct;

    public function update(
        Basket $basket,
        BasketProduct $basketProduct,
        UpdateBasketProductData $data
    ): void;

    public function updateQuantity(
        Basket $basket,
        BasketProduct $basketProduct,
        int $quantity = 0
    ): void;

    public function deleteById(Basket $basket, string $basketProductId): void;

    public function deleteByProductId(Basket $basket, string $productId): void;

    public function deleteByProductIdList(Basket $basket, array $productIdList): void;

    public function deleteAll(Basket $basket): void;
}
