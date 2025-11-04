<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageProduct\Product\Brand;

use Http\Project\Module\Http\Responses\AbstractResponse;
use Shop\Brand\Module\Entities\Brand;

class ProductBrandAttributesResponse extends AbstractResponse
{
    public function __construct(
        public readonly string $title,
    ) {}

    public static function fromEntity(Brand $brand): self
    {
        return self::from([
            'title' => $brand->title,
        ]);
    }
}
