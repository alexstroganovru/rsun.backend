<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageProduct\Product\Specification;

use Http\Project\Module\Http\Responses\AbstractResponse;
use Shop\Product\Module\Entities\Specification\ProductSpecificationValue;

class ProductSpecificationAttributesResponse extends AbstractResponse
{
    public function __construct(
        public readonly string $title,
        public readonly string $value,
    ) {}

    public static function fromEntity(ProductSpecificationValue $productSpecification): self
    {
        return self::from([
            'title' => $productSpecification->specification->title,
            'value' => $productSpecification->value,
        ]);
    }
}
