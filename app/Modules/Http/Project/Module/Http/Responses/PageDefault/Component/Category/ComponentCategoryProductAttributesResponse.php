<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageDefault\Component\Category;

use App\Enums\CurrencyEnum;
use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Project\Product\Module\Entities\ProjectProduct;

/**
 * @OA\Schema(
 *    schema="ComponentCategoryProductAttributesResponse",
 *
 *    @OA\Property(property="article", type="string", nullable=true),
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="annotation", type="string", nullable=true),
 *    @OA\Property(property="variant", type="string", nullable=true),
 *    @OA\Property(property="minimal", type="int", default=1),
 *    @OA\Property(property="unit", type="string", nullable=true),
 *    @OA\Property(property="price", type="int", default=0),
 *    @OA\Property(property="currency", ref="#/components/schemas/CurrencyEnum"),
 *    @OA\Property(property="inStock", type="int", default=0),
 * )
 */
class ComponentCategoryProductAttributesResponse extends AbstractResponse
{
    public function __construct(
        public readonly ?string $article = null,

        public readonly ?string $title = null,
        public readonly ?string $variant = null,

        public readonly ?string $annotation = null,

        public readonly int $minimal = 1,

        public readonly ?string $unit = null,

        public readonly float $price = 0,
        public readonly CurrencyEnum $currency = CurrencyEnum::RUB,

        public readonly int $inStock = 0,
    ) {}

    public static function fromEntity(ProjectProduct $projectProduct): self
    {
        return self::from([
            'article' => $projectProduct->article ?? $projectProduct->product->article,

            'title' => $projectProduct->title ?? $projectProduct->product->title,
            'variant' => $projectProduct->variant ?? $projectProduct->product->variant,

            'annotation' => $projectProduct->annotation ?? $projectProduct->product->annotation,

            'minimal' => $projectProduct->minimal ?? $projectProduct->product->minimal ?? 1,

            'unit' => $projectProduct->unit ?? $projectProduct->product->unit,

            'price' => $projectProduct->price_float ?? $projectProduct->product->price_float,
            'currency' => $projectProduct->currency ?? $projectProduct->product->currency,

            'inStock' => $projectProduct->in_stock ?? $projectProduct->product->in_stock ?? 0,
        ]);
    }
}
