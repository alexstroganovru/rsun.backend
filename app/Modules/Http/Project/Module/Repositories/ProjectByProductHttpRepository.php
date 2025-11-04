<?php

declare(strict_types=1);

namespace Http\Project\Module\Repositories;

use Http\Project\Module\Repositories\Contracts\ProjectByProductHttpRepositoryContract;
use Illuminate\Database\Eloquent\Collection;
use Project\Product\Module\Dictionaries\ProjectProductDictionary;
use Project\Product\Module\Entities\ProjectProduct;
use Project\Product\Module\Enums\ProjectProductStatusEnum;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Enums\ProductStatusEnum;

final readonly class ProjectByProductHttpRepository extends AbstractRepository implements ProjectByProductHttpRepositoryContract
{
    /**
     * @return Collection<ProjectProduct>
     */
    public function getSiblingListByProjectProduct(ProjectProduct $projectProduct): Collection
    {
        return $projectProduct->siblingsAndRoot()
            ->where(ProjectProductDictionary::FIELD_STATUS, ProjectProductStatusEnum::ONLINE)
            ->withWhereHas(
                ProjectProductDictionary::RELATIONSHIP_PRODUCT,
                static fn ($query) => $query->where(ProductDictionary::FIELD_STATUS, ProductStatusEnum::ONLINE)
            )
            ->get();
    }
}
