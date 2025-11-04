<?php

declare(strict_types=1);

namespace Project\Default\Module\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Project\Default\Module\Entities\Project;
use Project\Product\Module\Entities\ProjectProduct;
use Shop\Basket\Module\Entities\Basket;

interface ProjectBasketRepositoryContract
{
    public function findById(Project $project, string $basketId): Basket;

    public function firstByUserId(Project $project, string $userId): Basket;

    public function firstBySessionId(Project $project, string $sessionId): Basket;

    /** @return Collection<ProjectProduct> */
    public function getProjectProductListWithChildrenByProductIdList(Project $project, array $productIdList): Collection;

    public function getProjectProductIdListByProductIdList(Project $project, array $productIdList): array;

    public function load(Basket $basket, string|array $relationship = []): Basket;
}
