<?php

declare(strict_types=1);

namespace Shop\Order\Module\Data\OrderProduct;

use OpenApi\Annotations as OA;
use Shop\Order\Module\Data\AbstractData;
use Shop\Product\Module\Entities\Product;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="DeleteOrderProductData",
 *    required={"productId"},
 *
 *    @OA\Property(property="productId", type="string", format="uuid"),
 * )
 */
final class DeleteOrderProductData extends AbstractData
{
    public function __construct(
        #[Required, Uuid]
        public string $productId,
    ) {}

    public static function fromEntity(Product $product): self
    {
        return self::from([
            'productId' => $product->getKey(),
        ]);
    }
}
