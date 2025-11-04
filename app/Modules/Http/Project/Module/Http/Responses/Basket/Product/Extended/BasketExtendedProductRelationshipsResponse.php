<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Basket\Product\Extended;

use App\Dictionaries\ModelDictionary;
use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Project\Product\Module\Entities\ProjectProduct;
use Spatie\LaravelData\DataCollection;

/**
 * @OA\Schema(
 *    schema="BasketExtendedProductRelationshipsResponse",
 *
 *    @OA\Property(property="children", ref="#/components/schemas/BasketExtendedProductListResponse"),
 * )
 */
class BasketExtendedProductRelationshipsResponse extends AbstractResponse
{
    public function __construct(
        public readonly ?BasketExtendedProductListResponse $children = null,
    ) {}

    public static function fromEntity(ProjectProduct $projectProduct): self
    {
        return self::from([
            ModelDictionary::FIELD_CHILDREN => $projectProduct->relationLoaded(ModelDictionary::FIELD_CHILDREN) && $projectProduct->children->isNotEmpty() ?
                new BasketExtendedProductListResponse(
                    data: BasketExtendedProductResponse::collect($projectProduct->children
                        ->map(fn (ProjectProduct $projectProduct) => BasketExtendedProductResponse::fromEntity($projectProduct)),
                        DataCollection::class
                    ),
                    count: $projectProduct->children->count()
                ) : null,
        ]);
    }
}
