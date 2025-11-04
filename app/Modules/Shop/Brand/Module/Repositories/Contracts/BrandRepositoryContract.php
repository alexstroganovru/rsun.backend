<?php

declare(strict_types=1);

namespace Shop\Brand\Module\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Shop\Brand\Module\Data\Brand\ChangeStatusBrandData;
use Shop\Brand\Module\Data\Brand\CreateBrandData;
use Shop\Brand\Module\Data\Brand\UpdateBrandData;
use Shop\Brand\Module\Entities\Brand;

interface BrandRepositoryContract
{
    public function existsById(string $brandId): bool;

    public function findById(string $brandId): Brand;

    /** @return Collection<Brand> */
    public function getList(string|array $relationship = []): Collection;

    /** @return LengthAwarePaginator<Brand> */
    public function getListWithPagination(string|array $relationship = []): LengthAwarePaginator;

    public function load(Brand $brand, string|array $relationship = []): Brand;

    public function fresh(Brand $brand): Brand;

    public function create(CreateBrandData $data): Brand;

    public function update(Brand $brand, UpdateBrandData $data): void;

    public function delete(Brand $brand): void;

    public function changeStatus(Brand $brand, ChangeStatusBrandData $data): void;
}
