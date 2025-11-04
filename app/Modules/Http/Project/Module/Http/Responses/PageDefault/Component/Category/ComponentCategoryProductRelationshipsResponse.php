<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageDefault\Component\Category;

use App\Dictionaries\ModelDictionary;
use Http\Project\Module\Http\Responses\AbstractResponse;
use Http\Project\Module\Http\Responses\PageDefault\Component\Category\Flag\ComponentCategoryProductFlagListResponse;
use Http\Project\Module\Http\Responses\PageDefault\Component\Category\Flag\ComponentCategoryProductFlagResponse;
use OpenApi\Annotations as OA;
use Project\Product\Module\Entities\ProjectProduct;
use Shop\Product\Module\Entities\Flag\ProductFlag;
use Spatie\LaravelData\DataCollection;

/**
 * @OA\Schema(
 *    schema="ComponentCategoryProductRelationshipsResponse",
 *
 *    @OA\Property(property="children", ref="#/components/schemas/ComponentCategoryProductListResponse"),
 *    @OA\Property(property="flagList", ref="#/components/schemas/ComponentCategoryProductFlagListResponse"),
 * )
 */
class ComponentCategoryProductRelationshipsResponse extends AbstractResponse
{
    public function __construct(
        public readonly ?ComponentCategoryProductListResponse $children = null,

        public readonly ?ComponentCategoryProductFlagListResponse $flagList = null
    ) {}

    public static function fromEntity(ProjectProduct $projectProduct): self
    {
        return self::from([
            ModelDictionary::FIELD_CHILDREN => $projectProduct->relationLoaded(ModelDictionary::FIELD_CHILDREN) && $projectProduct->children->isNotEmpty() ?
                new ComponentCategoryProductListResponse(
                    data: ComponentCategoryProductResponse::collect($projectProduct->children
                        ->map(fn (ProjectProduct $projectProduct) => ComponentCategoryProductResponse::fromEntity($projectProduct)),
                        DataCollection::class
                    ),
                    count: $projectProduct->children->count()
                ) : null,
            'flagList' => $projectProduct->product->flagList && $projectProduct->product->flagList->count() > 0 ?
                new ComponentCategoryProductFlagListResponse(
                    data: ComponentCategoryProductFlagResponse::collect(
                        $projectProduct->product->flagList
                            ->map(static fn (ProductFlag $productFlag) => ComponentCategoryProductFlagResponse::fromEntity($productFlag)),
                        DataCollection::class
                    ),
                    count: $projectProduct->product->flagList->count()
                ) : null,
        ]);
    }
}
