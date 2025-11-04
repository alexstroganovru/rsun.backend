<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageProduct\Product;

use Http\Project\Module\Http\Responses\AbstractResponse;
use Project\Product\Module\Entities\ProjectProduct;

class ProductResponse extends AbstractResponse
{
    public function __construct(
        public readonly string $id,
        public readonly string $type,
        public readonly ProductAttributesResponse $attributes,
        public readonly ProductRelationshipsResponse $relationships,
        public readonly ProductLinksResponse $links,
    ) {}

    public static function fromEntity(ProjectProduct $projectProduct): self
    {
        return self::from([
            'id' => $projectProduct->getKey(),
            'type' => $projectProduct->getMorphClass(),
            'attributes' => ProductAttributesResponse::fromEntity($projectProduct),
            'relationships' => ProductRelationshipsResponse::fromEntity($projectProduct),
            'links' => ProductLinksResponse::fromEntity($projectProduct),
        ]);
    }
}
