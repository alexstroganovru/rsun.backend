<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Repositories;

use Shop\Basket\Module\Data\Basket\CreateBasketData;
use Shop\Basket\Module\Dictionaries\BasketDictionary;
use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Exceptions\Entity\Basket\BasketNotFound;
use Shop\Basket\Module\Repositories\Contracts\BasketCouponRepositoryContract;
use Shop\Basket\Module\Repositories\Contracts\BasketDiscountRepositoryContract;
use Shop\Basket\Module\Repositories\Contracts\BasketProductRepositoryContract;
use Shop\Basket\Module\Repositories\Contracts\BasketRepositoryContract;

final readonly class BasketRepository extends AbstractRepository implements BasketRepositoryContract
{
    private array $defaultRelationships;

    public function __construct(
        public BasketProductRepositoryContract $product,
        public BasketCouponRepositoryContract $coupon,
        public BasketDiscountRepositoryContract $discount,
    ) {
        $this->defaultRelationships = [
            BasketDictionary::RELATIONSHIP_BASKET_PRODUCT_LIST,
            BasketDictionary::RELATIONSHIP_BASKET_PRODUCT_LIST_WITH_PRODUCT,

            BasketDictionary::RELATIONSHIP_BASKET_COUPON_LIST,
            BasketDictionary::RELATIONSHIP_BASKET_COUPON_LIST_WITH_COUPON,

            BasketDictionary::RELATIONSHIP_BASKET_DISCOUNT_LIST,
            BasketDictionary::RELATIONSHIP_BASKET_DISCOUNT_LIST_WITH_DISCOUNT,
        ];
    }

    public function product(): BasketProductRepositoryContract
    {
        return $this->product;
    }

    public function discount(): BasketDiscountRepositoryContract
    {
        return $this->discount;
    }

    public function coupon(): BasketCouponRepositoryContract
    {
        return $this->coupon;
    }

    // ---

    public function existsById(string $basketId): bool
    {
        return Basket::query()->whereKey($basketId)->exists();
    }

    public function existsBySessionId(string $sessionId): bool
    {
        return Basket::query()->where(BasketDictionary::FIELD_SESSION_ID, $sessionId)->exists();
    }

    public function findById(string $basketId): Basket
    {
        return Basket::query()->whereKey($basketId)->first() ?? throw new BasketNotFound();
    }

    public function firstBySessionId(string $sessionId): Basket
    {
        return Basket::query()->whereDoesntHave(BasketDictionary::RELATIONSHIP_BASKET_ORDER)->latest()
            ->firstOrCreate([BasketDictionary::FIELD_SESSION_ID => $sessionId]);
    }

    public function fresh(Basket $basket): Basket
    {
        $load = [];

        foreach ($this->defaultRelationships as $relationship) {
            $basket->relationLoaded($relationship) && $load[] = $relationship;
        }

        ! blank($load) && $basket->load($load);

        return $basket;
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

    public function create(CreateBasketData $request): Basket
    {
        return Basket::query()->create($request->toArray());
    }
}
