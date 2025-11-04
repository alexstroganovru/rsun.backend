<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageProduct\Product\Brand;

use Http\Project\Module\Http\Responses\AbstractResponse;
use Shop\Brand\Module\Entities\Brand;

class ProductBrandResponse extends AbstractResponse
{
    public function __construct(
        public readonly string $id,
        public readonly string $type,
        public readonly ProductBrandAttributesResponse $attributes,
    ) {}

    public static function fromEntity(Brand $brand): self
    {
        return self::from([
            'id' => $brand->getKey(),
            'type' => $brand->getMorphClass(),
            'attributes' => ProductBrandAttributesResponse::fromEntity($brand),
        ]);
    }
}
