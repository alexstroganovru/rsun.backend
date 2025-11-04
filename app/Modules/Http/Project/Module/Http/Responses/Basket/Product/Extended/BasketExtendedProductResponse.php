<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Basket\Product\Extended;

use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Project\Product\Module\Entities\ProjectProduct;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="BasketExtendedProductResponse",
 *
 *    @OA\Property(property="type", type="string", default="project_product"),
 *    @OA\Property(property="id", type="string", format="uuid"),
 *    @OA\Property(property="attributes", ref="#/components/schemas/BasketExtendedProductAttributesResponse"),
 *    @OA\Property(property="relationships", ref="#/components/schemas/BasketExtendedProductAttributesResponse"),
 *    @OA\Property(property="links", ref="#/components/schemas/BasketExtendedProductLinksResponse"),
 * )
 */
class BasketExtendedProductResponse extends AbstractResponse
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $id,
        #[Required, StringType]
        public readonly string $type,
        #[Required, ArrayType(BasketExtendedProductAttributesResponse::class)]
        public readonly BasketExtendedProductAttributesResponse $attributes,
        #[Required, ArrayType(BasketExtendedProductRelationshipsResponse::class)]
        public readonly BasketExtendedProductRelationshipsResponse $relationships,
        #[Required, ArrayType(BasketExtendedProductLinksResponse::class)]
        public readonly BasketExtendedProductLinksResponse $links,
    ) {}

    public static function fromEntity(ProjectProduct $projectProduct): self
    {
        return self::from([
            'id' => $projectProduct->getKey(),
            'type' => $projectProduct->getMorphClass(),
            'attributes' => BasketExtendedProductAttributesResponse::fromEntity($projectProduct),
            'relationships' => BasketExtendedProductRelationshipsResponse::fromEntity($projectProduct),
            'links' => BasketExtendedProductLinksResponse::fromEntity($projectProduct),
        ]);
    }
}
