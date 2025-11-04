<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Repositories;

use Shop\Basket\Module\Data\BasketCoupon\CreateBasketCouponData;
use Shop\Basket\Module\Data\BasketCoupon\UpdateBasketCouponData;
use Shop\Basket\Module\Dictionaries\BasketCouponDictionary;
use Shop\Basket\Module\Dictionaries\BasketDictionary;
use Shop\Basket\Module\Entities\Basket;
use Shop\Basket\Module\Entities\BasketCoupon;
use Shop\Basket\Module\Exceptions\Entity\BasketCoupon\BasketCouponNotCreated;
use Shop\Basket\Module\Exceptions\Entity\BasketCoupon\BasketCouponNotFound;
use Shop\Basket\Module\Exceptions\Entity\BasketCoupon\BasketCouponNotUpdated;
use Shop\Basket\Module\Repositories\Contracts\BasketCouponRepositoryContract;
use Shop\Coupon\Module\Dictionaries\CouponDictionary;
use Shop\Coupon\Module\Entities\Coupon;
use Shop\Coupon\Module\Repositories\Contracts\CouponRepositoryContract;
use Throwable;

final readonly class BasketCouponRepository extends AbstractRepository implements BasketCouponRepositoryContract
{
    public function __construct(
        public CouponRepositoryContract $realCoupon,
        private array $defaultRelationships = [
            BasketDictionary::RELATIONSHIP_BASKET_COUPON_LIST,
            BasketDictionary::RELATIONSHIP_BASKET_COUPON_LIST_WITH_COUPON,
        ],
    ) {}

    public function realCoupon(): CouponRepositoryContract
    {
        return $this->realCoupon;
    }

    // ---

    public function existsById(Basket $basket, string $basketCouponId): bool
    {
        return $basket->couponList()->whereKey($basketCouponId)->exists();
    }

    public function existsByCouponId(Basket $basket, string $couponId): bool
    {
        return $basket->couponList()->where(CouponDictionary::FIELD_RELATION_ID, $couponId)->exists();
    }

    public function findById(Basket $basket, string $basketCouponId): BasketCoupon
    {
        return $basket->couponList()->whereKey($basketCouponId)
            ->first() ?? throw new BasketCouponNotFound();
    }

    public function findByCouponId(Basket $basket, string $couponId): BasketCoupon
    {
        return $basket->couponList()->where(CouponDictionary::FIELD_RELATION_ID, $couponId)
            ->first() ?? throw new BasketCouponNotFound();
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

    public function create(Basket $basket, CreateBasketCouponData $data): BasketCoupon
    {
        try {
            return $basket->couponList()->create([
                CouponDictionary::FIELD_RELATION_ID => $data->couponId,

                ...$data->except('couponId', 'appliedValue')->toArray(),
                BasketCouponDictionary::FIELD_APPLIED_VALUE => $data->appliedValue,
            ]);
        } catch (Throwable $e) {
            report($e);
            throw new BasketCouponNotCreated();
        }
    }

    public function attach(Basket $basket, Coupon $coupon): BasketCoupon
    {
        return $this->create($basket, CreateBasketCouponData::fromEntity($coupon));
    }

    public function update(
        Basket $basket,
        BasketCoupon $basketCoupon,
        UpdateBasketCouponData $data
    ): void {
        $basketCoupon = $this->findById($basket, $basketCoupon->getKey());

        try {
            $basketCoupon->update($data->toArray());
        } catch (Throwable $e) {
            report($e);
            throw new BasketCouponNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function deleteById(Basket $basket, string $basketCouponId): void
    {
        $this->findById($basket, $basketCouponId)->delete();
    }

    public function deleteByCouponId(Basket $basket, string $couponId): void
    {
        $this->findByCouponId($basket, $couponId)->delete();
    }

    public function deleteAll(Basket $basket): void
    {
        $couponListId = $basket->couponList()->pluck(BasketCouponDictionary::FIELD_ID);

        $basket->couponList()->whereKey($couponListId)->delete();
    }
}
