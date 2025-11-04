<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageProduct\Product\Specification;

use Http\Project\Module\Http\Responses\AbstractResponse;
use Shop\Product\Module\Entities\Specification\ProductSpecificationValue;

class ProductSpecificationResponse extends AbstractResponse
{
    public function __construct(
        public readonly string $id,
        public readonly string $type,
        public readonly ProductSpecificationAttributesResponse $attributes,
    ) {}

    public static function fromEntity(ProductSpecificationValue $productSpecification): self
    {
        return self::from([
            'id' => $productSpecification->getKey(),
            'type' => 'specification',
            'attributes' => ProductSpecificationAttributesResponse::fromEntity($productSpecification),
        ]);
    }
}
