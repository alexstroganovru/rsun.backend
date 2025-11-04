<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageDefault\Component\Category\Flag;

use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Shop\Product\Module\Entities\Flag\ProductFlag;

/**
 * @OA\Schema(
 *    schema="ComponentCategoryProductFlagAttributesResponse",
 *
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="bgColor", type="string"),
 *    @OA\Property(property="color", type="string"),
 * )
 */
class ComponentCategoryProductFlagAttributesResponse extends AbstractResponse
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
