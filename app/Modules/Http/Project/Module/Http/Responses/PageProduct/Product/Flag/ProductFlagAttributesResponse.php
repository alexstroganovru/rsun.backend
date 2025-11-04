<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageProduct\Product\Flag;

use Http\Project\Module\Http\Responses\AbstractResponse;
use Shop\Product\Module\Entities\Flag\ProductFlag;

class ProductFlagAttributesResponse extends AbstractResponse
{
    public function __construct(
        public readonly string $title,
        public readonly string $bgColor,
        public readonly string $color,
    ) {}

    public static function fromEntity(ProductFlag $productFlag): self
    {
        return self::from([
            'title' => $productFlag->title,
            'bgColor' => $productFlag->bg_color,
            'color' => $productFlag->color,
        ]);
    }
}
