<?php

declare(strict_types=1);

namespace Project\Default\Module\Repositories;

use App\Dictionaries\ModelDictionary;
use Default\User\Module\Dictionaries\UserDictionary;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Entities\Project;
use Project\Default\Module\Exceptions\Entity\Basket\ProjectBasketNotFound;
use Project\Default\Module\Repositories\Contracts\ProjectBasketRepositoryContract;
use Project\Product\Module\Dictionaries\ProjectProductDictionary;
use Project\Product\Module\Entities\ProjectProduct;
use Shop\Basket\Module\Dictionaries\BasketDictionary;
use Shop\Basket\Module\Entities\Basket;
use Shop\Product\Module\Dictionaries\ProductDictionary;

final readonly class ProjectBasketRepository extends AbstractRepository implements ProjectBasketRepositoryContract
{
    public array $defaultRelationships;

    public function __construct()
    {
        $this->defaultRelationships = [
            BasketDictionary::RELATIONSHIP_BASKET_PRODUCT_LIST,
            BasketDictionary::RELATIONSHIP_BASKET_PRODUCT_LIST_WITH_PRODUCT,

            BasketDictionary::RELATIONSHIP_BASKET_COUPON_LIST,
            BasketDictionary::RELATIONSHIP_BASKET_COUPON_LIST_WITH_COUPON,

            BasketDictionary::RELATIONSHIP_BASKET_DISCOUNT_LIST,
            BasketDictionary::RELATIONSHIP_BASKET_DISCOUNT_LIST_WITH_DISCOUNT,
        ];
    }

    public function findById(Project $project, string $basketId): Basket
    {
        return $project->basketList()->whereKey($basketId)->first() ?? throw new ProjectBasketNotFound();
    }

    public function firstByUserId(Project $project, string $userId): Basket
    {
        return $project->basketList()->whereDoesntHave(BasketDictionary::RELATIONSHIP_BASKET_ORDER)->latest()
            ->firstOrCreate([UserDictionary::FIELD_RELATION_ID => $userId]);
    }

    public function firstBySessionId(Project $project, string $sessionId): Basket
    {
        return $project->basketList()
            ->whereDoesntHave(BasketDictionary::RELATIONSHIP_BASKET_ORDER)
            ->where(BasketDictionary::FIELD_SESSION_ID, $sessionId)
            ->first() ?? $project->basketList()->create([BasketDictionary::FIELD_SESSION_ID => $sessionId]);
    }

    /** @return Collection<ProjectProduct> */
    public function getProjectProductListWithChildrenByProductIdList(Project $project, array $productIdList): Collection
    {
        return ProjectProduct::query()
            ->whereKey($this->getRootProjectProductIdListByProductIdList($project, $productIdList))
            ->where(ProjectDictionary::FIELD_RELATION_ID, $project->getKey())
            ->with(ModelDictionary::FIELD_CHILDREN)
            ->get();
    }

    public function getProjectProductIdListByProductIdList(Project $project, array $productIdList): array
    {
        return DB::query()->select(ProjectProductDictionary::FIELD_ID, ProductDictionary::FIELD_RELATION_ID)
            ->from(ProjectProductDictionary::TABLE)
            ->where(ProjectDictionary::FIELD_RELATION_ID, $project->getKey())
            ->whereIn(ProductDictionary::FIELD_RELATION_ID, $productIdList)
            ->get()
            ->mapWithKeys(static fn ($projectProduct) => [
                $projectProduct->{ProductDictionary::FIELD_RELATION_ID} => $projectProduct->{ProjectProductDictionary::FIELD_ID},
            ])
            ->toArray();
    }

    public function getRootProjectProductIdListByProductIdList(Project $project, array $productIdList): array
    {
        $fieldId = ProjectProductDictionary::FIELD_ID;
        $fieldParentId = ProjectProductDictionary::FIELD_PARENT_ID;

        return DB::query()->select($fieldId, $fieldParentId)
            ->from(ProjectProductDictionary::TABLE)
            ->where(ProjectDictionary::FIELD_RELATION_ID, $project->getKey())
            ->whereIn(ProductDictionary::FIELD_RELATION_ID, $productIdList)
            ->get()
            ->map(static fn ($projectProduct) => $projectProduct->{$fieldParentId} ?? $projectProduct->{$fieldId})
            ->toArray();
    }

    public function load(Basket $basket, string|array $relationship = []): Basket
    {
        if (is_string($relationship)) {
            $relationship = ! str_contains($relationship, ',') ? [$relationship] : explode(',', $relationship);
        }

        $relationship = collect($relationship)->map(static fn (string $element) => mb_trim($element))->all();

        $basket->load(array_unique(array_merge($relationship, $this->defaultRelationships)));

        return $basket;
    }
}
