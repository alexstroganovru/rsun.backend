<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Data\BasketProduct;

use OpenApi\Annotations as OA;
use Shop\Basket\Module\Data\AbstractData;
use Shop\Product\Module\Entities\Product;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="AttachBasketProductData",
 *    required={"productId"},
 *
 *    @OA\Property(property="productId", type="string", format="uuid"),
 *    @OA\Property(property="quantity", type="int"),
 * )
 */
final class AttachBasketProductData extends AbstractData
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $productId,
        #[IntegerType]
        public readonly int $quantity = 0,
    ) {}

    public static function fromEntity(Product $product): self
    {
        return self::from([
            'productId' => $product->getKey(),
            'quantity' => $product->minimal ?? 1,
        ]);
    }
}
