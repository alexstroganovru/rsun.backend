<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Repositories;

use Shop\Basket\Module\Data\BasketDiscount\CreateBasketDiscountData;
use Shop\Basket\Module\Data\BasketDiscount\UpdateBasketDiscountData;
use Shop\Basket\Module\Dictionaries\BasketDictionary;
use Shop\Basket\Module\Dictionaries\BasketDiscountDictionary;
use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Entities\BasketDiscount;
use Shop\Basket\Module\Exceptions\Entity\BasketDiscount\BasketDiscountNotCreated;
use Shop\Basket\Module\Exceptions\Entity\BasketDiscount\BasketDiscountNotFound;
use Shop\Basket\Module\Exceptions\Entity\BasketDiscount\BasketDiscountNotUpdated;
use Shop\Basket\Module\Repositories\Contracts\BasketDiscountRepositoryContract;
use Shop\Discount\Module\Dictionaries\DiscountDictionary;
use Shop\Discount\Module\Entities\Discount;
use Shop\Discount\Module\Repositories\Contracts\DiscountRepositoryContract;
use Throwable;

final readonly class BasketDiscountRepository extends AbstractRepository implements BasketDiscountRepositoryContract
{
    private array $defaultRelationships;

    public function __construct(
        public DiscountRepositoryContract $realDiscount,
    ) {
        $this->defaultRelationships = [
            BasketDictionary::RELATIONSHIP_BASKET_DISCOUNT_LIST,
            BasketDictionary::RELATIONSHIP_BASKET_DISCOUNT_LIST_WITH_DISCOUNT,
        ];
    }

    public function realDiscount(): DiscountRepositoryContract
    {
        return $this->realDiscount;
    }

    // ---

    public function existsById(Basket $basket, string $basketDiscountId): bool
    {
        return $basket->discountList()->whereKey($basketDiscountId)->exists();
    }

    public function existsByDiscountId(Basket $basket, string $discountId): bool
    {
        return $basket->discountList()->where(DiscountDictionary::FIELD_RELATION_ID, $discountId)->exists();
    }

    public function findById(Basket $basket, string $basketDiscountId): BasketDiscount
    {
        return $basket->discountList()->whereKey($basketDiscountId)
            ->first() ?? throw new BasketDiscountNotFound();
    }

    public function findByDiscountId(Basket $basket, string $discountId): BasketDiscount
    {
        return $basket->discountList()->where(DiscountDictionary::FIELD_RELATION_ID, $discountId)
            ->first() ?? throw new BasketDiscountNotFound();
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

    public function create(Basket $basket, CreateBasketDiscountData $data): BasketDiscount
    {
        try {
            return $basket->discountList()->create([
                DiscountDictionary::FIELD_RELATION_ID => $data->discountId,

                ...$data->except('discountId', 'appliedValue')->toArray(),
                BasketDiscountDictionary::FIELD_APPLIED_VALUE => $data->appliedValue,
            ]);
        } catch (Throwable $e) {
            report($e);
            throw new BasketDiscountNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function attach(Basket $basket, Discount $discount): BasketDiscount
    {
        return $this->create($basket, CreateBasketDiscountData::fromEntity($discount));
    }

    public function update(
        Basket $basket,
        BasketDiscount $basketDiscount,
        UpdateBasketDiscountData $data
    ): void {
        $basketDiscount = $this->findById($basket, $basketDiscount->getKey());

        try {
            $basketDiscount->update($data->toArray());
        } catch (Throwable $e) {
            report($e);
            throw new BasketDiscountNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function deleteById(Basket $basket, string $basketDiscountId): void
    {
        $this->findById($basket, $basketDiscountId)->delete();
    }

    public function deleteByDiscountId(Basket $basket, string $discountId): void
    {
        $this->findByDiscountId($basket, $discountId)->delete();
    }

    public function deleteAll(Basket $basket): void
    {
        $discountListId = $basket->discountList()->pluck(BasketDiscountDictionary::FIELD_ID);

        $basket->discountList()->whereKey($discountListId)->delete();
    }
}
