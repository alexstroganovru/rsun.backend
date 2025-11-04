<?php

declare(strict_types=1);

namespace Shop\Product\Module\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Shop\Product\Module\Data\Product\ChangeStatusProductData;
use Shop\Product\Module\Data\Product\CreateProductData;
use Shop\Product\Module\Data\Product\UpdateProductData;
use Shop\Product\Module\Entities\Product;

interface ProductRepositoryContract
{
    public function existsById(string $productId): bool;

    public function findById(string $productId, string|array $relationship = []): Product;

    /** @return Collection<Product> */
    public function getList(string|array $relationship = []): Collection;

    /** @return LengthAwarePaginator<Product> */
    public function getListWithPagination(string|array $relationship = []): LengthAwarePaginator;

    public function getRootListWithPagination(string|array $relationship = []): LengthAwarePaginator;

    public function load(Product $product, string|array $relationship = []): Product;

    public function fresh(Product $product): Product;

    public function create(CreateProductData $data): Product;

    public function update(Product $product, UpdateProductData $data): void;

    public function delete(Product $product): void;

    public function changeStatus(Product $product, ChangeStatusProductData $data): void;
}
