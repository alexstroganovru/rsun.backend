<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageDefault\Component\Category;

use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Project\Product\Module\Entities\ProjectProduct;

/**
 * @OA\Schema(
 *    schema="ComponentCategoryProductResponse",
 *
 *    @OA\Property(property="type", type="string", default="project_product"),
 *    @OA\Property(property="id", type="string", format="uuid"),
 *    @OA\Property(property="attributes", ref="#/components/schemas/ComponentCategoryProductAttributesResponse"),
 *    @OA\Property(property="relationships", ref="#/components/schemas/ComponentCategoryProductRelationshipsResponse"),
 *    @OA\Property(property="links", ref="#/components/schemas/ComponentCategoryProductLinksResponse"),
 * )
 */
class ComponentCategoryProductResponse extends AbstractResponse
{
    public function __construct(
        public readonly string $id,
        public readonly string $type,
        public readonly ComponentCategoryProductAttributesResponse $attributes,
        public readonly ComponentCategoryProductRelationshipsResponse $relationships,
        public readonly ComponentCategoryProductLinksResponse $links,
    ) {}

    public static function fromEntity(ProjectProduct $projectProduct): self
    {
        return self::from([
            'id' => $projectProduct->getKey(),
            'type' => $projectProduct->getMorphClass(),
            'attributes' => ComponentCategoryProductAttributesResponse::fromEntity($projectProduct),
            'relationships' => ComponentCategoryProductRelationshipsResponse::fromEntity($projectProduct),
            'links' => ComponentCategoryProductLinksResponse::fromEntity($projectProduct),
        ]);
    }
}
