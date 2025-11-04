<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageProduct\Product\Flag;

use Http\Project\Module\Http\Responses\AbstractResponse;
use Shop\Product\Module\Entities\Flag\ProductFlag;

class ProductFlagResponse extends AbstractResponse
{
    public function __construct(
        public readonly string $id,
        public readonly string $type,
        public readonly ProductFlagAttributesResponse $attributes,
    ) {}

    public static function fromEntity(ProductFlag $productFlag): self
    {
        return self::from([
            'id' => $productFlag->getKey(),
            'type' => $productFlag->getMorphClass(),
            'attributes' => ProductFlagAttributesResponse::fromEntity($productFlag),
        ]);
    }
}
