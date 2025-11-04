<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Data\BasketProduct;

use OpenApi\Annotations as OA;
use Shop\Basket\Module\Data\AbstractData;
use Shop\Product\Module\Entities\Product;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="DeleteBasketProductData",
 *    required={"productId"},
 *
 *    @OA\Property(property="productId", type="string", format="uuid"),
 * )
 */
final class DeleteBasketProductData extends AbstractData
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $productId,
    ) {}

    public static function fromEntity(Product $product): self
    {
        return self::from([
            'productId' => $product->getKey(),
        ]);
    }
}
