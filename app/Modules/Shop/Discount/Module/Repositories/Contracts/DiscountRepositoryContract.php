<?php

declare(strict_types=1);

namespace Shop\Discount\Module\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Shop\Discount\Module\Data\Discount\ChangeStatusDiscountData;
use Shop\Discount\Module\Data\Discount\CreateDiscountData;
use Shop\Discount\Module\Data\Discount\UpdateDiscountData;
use Shop\Discount\Module\Entities\Discount;

interface DiscountRepositoryContract
{
    public function existsById(string $discountId): bool;

    public function findById(string $discountId, string|array $relationship = []): Discount;

    /** @return Collection<Discount> */
    public function getList(string|array $relationship = []): Collection;

    /** @return LengthAwarePaginator<Discount> */
    public function getListWithPagination(string|array $relationship = []): LengthAwarePaginator;

    public function load(Discount $discount, string|array $relationship = []): Discount;

    public function fresh(Discount $discount): Discount;

    public function create(CreateDiscountData $data): Discount;

    public function update(Discount $discount, UpdateDiscountData $data): void;

    public function delete(Discount $discount): void;

    public function changeStatus(Discount $discount, ChangeStatusDiscountData $data): void;
}
