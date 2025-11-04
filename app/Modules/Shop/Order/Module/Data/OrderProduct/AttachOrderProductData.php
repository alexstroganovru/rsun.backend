<?php

declare(strict_types=1);

namespace Shop\Order\Module\Data\OrderProduct;

use OpenApi\Annotations as OA;
use Shop\Order\Module\Data\AbstractData;
use Shop\Product\Module\Entities\Product;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="AttachOrderProductData",
 *
 *    @OA\Property(property="productId", type="string", format="uuid"),
 *    @OA\Property(property="quantity", type="int"),
 * )
 */
final class AttachOrderProductData extends AbstractData
{
    public function __construct(
        #[Required, Uuid]
        public string $productId,
        #[IntegerType]
        public int $quantity = 0,
    ) {}

    public static function fromEntity(Product $product): self
    {
        return self::from([
            'productId' => $product->getKey(),
            'quantity' => $product->minimal ?? 1,
        ]);
    }
}
