<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Shop\Basket\Module\Data\BasketProduct\AddBasketProductData;
use Shop\Basket\Module\Data\BasketProduct\CreateBasketProductData;
use Shop\Basket\Module\Data\BasketProduct\UpdateBasketProductData;
use Shop\Basket\Module\Dictionaries\BasketDictionary;
use Shop\Basket\Module\Dictionaries\BasketProductDictionary;
use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Entities\BasketProduct;
use Shop\Basket\Module\Exceptions\Entity\BasketProduct\BasketProductNotCreated;
use Shop\Basket\Module\Exceptions\Entity\BasketProduct\BasketProductNotFound;
use Shop\Basket\Module\Exceptions\Entity\BasketProduct\BasketProductNotUpdated;
use Shop\Basket\Module\Repositories\Contracts\BasketProductRepositoryContract;
use Shop\Order\Module\Exceptions\Entity\OrderProduct\OrderProductNotUpdated;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Repositories\Contracts\ProductRepositoryContract;
use Throwable;

final readonly class BasketProductRepository extends AbstractRepository implements BasketProductRepositoryContract
{
    private array $defaultRelationships;

    public function __construct(
        public ProductRepositoryContract $realProduct,
    ) {
        $this->defaultRelationships = [BasketDictionary::RELATIONSHIP_BASKET_PRODUCT_LIST];
    }

    public function realProduct(): ProductRepositoryContract
    {
        return $this->realProduct;
    }

    // ---

    public function existsById(Basket $basket, string $basketProductId): bool
    {
        return $basket->productList()->whereKey($basketProductId)->exists();
    }

    public function existsByProductId(Basket $basket, string $productId): bool
    {
        return $basket->productList()->where(ProductDictionary::FIELD_RELATION_ID, $productId)->exists();
    }

    public function findById(Basket $basket, string $basketProductId): BasketProduct
    {
        return $basket->productAllList()->whereKey($basketProductId)
            ->first() ?? throw new BasketProductNotFound();
    }

    public function findByProductId(Basket $basket, string $productId): BasketProduct
    {
        return $basket->productList()
            ->where(ProductDictionary::FIELD_RELATION_ID, $productId)
            ->first() ?? throw new BasketProductNotFound();
    }

    public function findByProductTitle(Basket $basket, string $title): BasketProduct
    {
        return $basket->productList()
            ->where(BasketProductDictionary::FIELD_TITLE, $title)
            ->first() ?? throw new BasketProductNotFound();
    }

    public function getListByProductId(Basket $basket, array $productIdList): Collection
    {
        return $basket->productList()->whereIn(ProductDictionary::FIELD_RELATION_ID, $productIdList)->get();
    }

    public function load(Basket $basket, string|array $relationship = []): Basket
    {
        if (is_string($relationship)) {
            $relationship = ! str_contains($relationship, ',') ? [$relationship] : explode(',', $relationship);
        }

        $relationship = array_map(static fn (string $element) => mb_trim($element), $relationship);

        $basket->load(array_unique(array_merge($relationship, $this->defaultRelationships)));

        return $basket;
    }

    public function fresh(Basket $basket, BasketProduct $basketProduct): BasketProduct
    {
        return $this->findById($basket, $basketProduct->getKey());
    }

    public function create(Basket $basket, CreateBasketProductData $data): BasketProduct
    {
        try {
            return $basket->productList()->create($data->toArray());
        } catch (Throwable $e) {
            report($e);
            throw new BasketProductNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function add(Basket $basket, AddBasketProductData $data): BasketProduct
    {
        try {
            return $basket->productList()->create([
                ProductDictionary::FIELD_RELATION_ID => $data->productId,
                ...$data->except('productId')->toArray(),
            ]);
        } catch (Throwable $e) {
            report($e);
            throw new BasketProductNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function attach(Basket $basket, Product $product): BasketProduct
    {
        return $this->add($basket, AddBasketProductData::fromEntity($product));
    }

    public function update(
        Basket $basket,
        BasketProduct $basketProduct,
        UpdateBasketProductData $data
    ): void {
        $basketProduct = $this->findById($basket, $basketProduct->getKey());

        try {
            $basketProduct->update($data->toArray());
        } catch (Throwable $e) {
            report($e);
            throw new OrderProductNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function updateQuantity(
        Basket $basket,
        BasketProduct $basketProduct,
        int $quantity = 0
    ): void {
        $basketProduct = $this->findById($basket, $basketProduct->getKey());

        try {
            $basketProduct->update([BasketProductDictionary::FIELD_QUANTITY => max($quantity, 0)]);
        } catch (Throwable $e) {
            report($e);
            throw new BasketProductNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function deleteById(Basket $basket, string $basketProductId): void
    {
        $this->findById($basket, $basketProductId)->update([BasketProductDictionary::FIELD_QUANTITY => 0]);
    }

    public function deleteByProductId(Basket $basket, string $productId): void
    {
        $this->findByProductId($basket, $productId)->update([BasketProductDictionary::FIELD_QUANTITY => 0]);
    }

    public function deleteByProductIdList(Basket $basket, array $productIdList): void
    {
        $basketProductIdList = $this->getListByProductId($basket, $productIdList)
            ->map(static fn (BasketProduct $basketProduct) => $basketProduct->getKey());

        $basket->productList()->whereIn(BasketProductDictionary::FIELD_ID, $basketProductIdList)
            ->update([BasketProductDictionary::FIELD_QUANTITY => 0]);
    }

    public function deleteAll(Basket $basket): void
    {
        $productIdList = $basket->productList()->pluck(BasketProductDictionary::FIELD_ID);

        $basket->productList()->whereKey($productIdList)->update([BasketProductDictionary::FIELD_QUANTITY => 0]);
    }
}
