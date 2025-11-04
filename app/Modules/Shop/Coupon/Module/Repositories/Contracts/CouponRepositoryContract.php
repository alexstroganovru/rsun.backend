<?php

declare(strict_types=1);

namespace Shop\Coupon\Module\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Shop\Coupon\Module\Data\Coupon\ChangeStatusCouponData;
use Shop\Coupon\Module\Data\Coupon\CreateCouponData;
use Shop\Coupon\Module\Data\Coupon\UpdateCouponData;
use Shop\Coupon\Module\Entities\Coupon;

interface CouponRepositoryContract
{
    public function existsById(string $couponId): bool;

    public function findById(string $couponId, string|array $relationship = []): Coupon;

    /** @return Collection<Coupon> */
    public function getList(string|array $relationship = []): Collection;

    /** @return LengthAwarePaginator<Coupon> */
    public function getListWithPagination(string|array $relationship = []): LengthAwarePaginator;

    public function load(Coupon $coupon, string|array $relationship = []): Coupon;

    public function fresh(Coupon $coupon): Coupon;

    public function create(CreateCouponData $data): Coupon;

    public function update(Coupon $coupon, UpdateCouponData $data): void;

    public function delete(Coupon $coupon): void;

    public function changeStatus(Coupon $coupon, ChangeStatusCouponData $data): void;
}
