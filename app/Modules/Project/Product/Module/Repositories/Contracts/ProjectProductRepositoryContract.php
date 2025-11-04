<?php

declare(strict_types=1);

namespace Project\Product\Module\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Project\Default\Module\Entities\Project;
use Project\Default\Module\Repositories\Contracts\Config\ProjectUrlRepositoryContract;
use Project\Product\Module\Data\ProjectProduct\AttachProjectProductData;
use Project\Product\Module\Data\ProjectProduct\ChangeStatusProjectProductData;
use Project\Product\Module\Data\ProjectProduct\CreateProjectProductData;
use Project\Product\Module\Data\ProjectProduct\UpdateProjectProductData;
use Project\Product\Module\Entities\ProjectProduct;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Repositories\Contracts\ProductRepositoryContract;

interface ProjectProductRepositoryContract
{
    public function realProduct(): ProductRepositoryContract;

    public function url(): ProjectUrlRepositoryContract;

    // ---

    public function existsById(Project $project, string $projectProductId): bool;

    public function existsBySlug(Project $project, string $slug): bool;

    public function existsByPath(Project $project, string $path): bool;

    public function findById(Project $project, string $projectProductId): ProjectProduct;

    public function findBySlug(Project $project, string $slug): ProjectProduct;

    public function findByPath(Project $project, string $path): ProjectProduct;

    public function getListById(Project $project, array $projectProductIdList): Collection;

    public function load(
        Project $project,
        ProjectProduct $projectProduct,
        string|array $relationship = []
    ): ProjectProduct;

    public function fresh(Project $project, ProjectProduct $projectProduct): ProjectProduct;

    public function create(Project $project, CreateProjectProductData $data): ProjectProduct;

    public function attach(
        Project $project,
        Product $product,
        AttachProjectProductData $data
    ): ProjectProduct;

    public function update(
        Project $project,
        ProjectProduct $projectProduct,
        UpdateProjectProductData $data
    ): void;

    public function delete(
        Project $project,
        ProjectProduct $projectProduct
    ): void;

    public function changeStatus(
        Project $project,
        ProjectProduct $projectProduct,
        ChangeStatusProjectProductData $data
    ): void;
}
