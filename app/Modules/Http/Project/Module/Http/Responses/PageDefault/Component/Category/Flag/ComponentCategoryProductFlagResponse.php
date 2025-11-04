<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageDefault\Component\Category\Flag;

use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Shop\Product\Module\Entities\Flag\ProductFlag;

/**
 * @OA\Schema(
 *    schema="ComponentCategoryProductFlagResponse",
 *
 *    @OA\Property(property="type", type="string"),
 *    @OA\Property(property="id", type="string", format="uuid"),
 *    @OA\Property(property="attributes", ref="#/components/schemas/ComponentCategoryProductFlagAttributesResponse"),
 * )
 */
class ComponentCategoryProductFlagResponse extends AbstractResponse
{
    public function __construct(
        public readonly string $id,
        public readonly string $type,
        public readonly ComponentCategoryProductFlagAttributesResponse $attributes,
    ) {}

    public static function fromEntity(ProductFlag $productFlag): self
    {
        return self::from([
            'id' => $productFlag->getKey(),
            'type' => $productFlag->getMorphClass(),
            'attributes' => ComponentCategoryProductFlagAttributesResponse::fromEntity($productFlag),
        ]);
    }
}
