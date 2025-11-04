<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageProduct\Product;

use App\Enums\CurrencyEnum;
use Http\Project\Module\Http\Responses\AbstractResponse;
use Project\Product\Module\Entities\ProjectProduct;

class ProductAttributesResponse extends AbstractResponse
{
    public function __construct(
        public readonly ?string $article = null,

        public readonly ?string $title = null,
        public readonly ?string $variant = null,

        public readonly ?string $annotation = null,
        public readonly ?string $description = null,
        public readonly ?string $specification = null,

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
            'description' => $projectProduct->description ?? $projectProduct->product->description,

            'specification' => $projectProduct->specification ?? $projectProduct->product->specification,

            'minimal' => $projectProduct->minimal ?? $projectProduct->product->minimal ?? 1,

            'unit' => $projectProduct->unit ?? $projectProduct->product->unit,

            'price' => $projectProduct->price_float ?? $projectProduct->product->price_float,
            'currency' => $projectProduct->currency ?? $projectProduct->product->currency,

            'inStock' => $projectProduct->in_stock ?? 0,
        ]);
    }
}
